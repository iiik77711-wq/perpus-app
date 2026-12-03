<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const form = useForm({
    kode_buku: '',
    judul: '',
    pengarang: '',
    penerbit: '',
    tahun: '',
    stok: 1,
});

const statusKode = ref('');
let timerKode = null;
let permintaanKode = null;

async function periksaKode() {
    if (permintaanKode) {
        permintaanKode.abort();
    }

    permintaanKode = new AbortController();
    statusKode.value = 'memeriksa';

    try {
        const respons = await axios.get(route('books.cek-kode'), {
            params: { kode_buku: form.kode_buku.trim() },
            signal: permintaanKode.signal,
        });

        statusKode.value = respons.data.tersedia ? 'tersedia' : 'terpakai';
    } catch (error) {
        if (axios.isCancel(error)) {
            return;
        }
        statusKode.value = 'gagal';
    }
}

watch(() => form.kode_buku, (nilai) => {
    clearTimeout(timerKode);

    if (!nilai || nilai.trim() === '') {
        if (permintaanKode) {
            permintaanKode.abort();
        }
        statusKode.value = '';
        return;
    }

    timerKode = setTimeout(periksaKode, 400);
});

onBeforeUnmount(() => {
    clearTimeout(timerKode);
    if (permintaanKode) {
        permintaanKode.abort();
    }
});

function submit() {
    form.post(route('books.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-4xl mx-auto space-y-5">
            <div class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 text-white shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold">Tambah Buku</h1>
                    <p class="text-xs text-blue-100 mt-0.5">Input data buku dengan validasi kode otomatis (AJAX)</p>
                </div>
                <Link
                    href="/books"
                    class="bg-white/15 hover:bg-white/25 text-white text-sm font-medium px-3.5 py-2 rounded-lg transition"
                >
                    ← Kembali
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl border border-slate-200 border-t-4 border-t-blue-600 shadow-sm p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kode Buku</label>
                        <input
                            v-model="form.kode_buku"
                            type="text"
                            placeholder="Contoh: BK-109"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="statusKode === 'memeriksa'" class="mt-1 text-xs text-slate-500">Memeriksa kode buku...</div>
                        <div v-else-if="statusKode === 'tersedia'" class="mt-1 text-xs font-medium text-emerald-700">Kode buku tersedia.</div>
                        <div v-else-if="statusKode === 'terpakai'" class="mt-1 text-xs font-medium text-rose-600">
                            Kode buku sudah terdaftar. Gunakan kode lain.
                        </div>
                        <div v-else-if="statusKode === 'gagal'" class="mt-1 text-xs text-amber-700">
                            Pemeriksaan otomatis gagal; server akan memeriksa saat disimpan.
                        </div>
                        <div v-if="form.errors.kode_buku" class="mt-1 text-xs text-rose-600">{{ form.errors.kode_buku }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Judul Buku</label>
                        <input
                            v-model="form.judul"
                            type="text"
                            placeholder="Masukkan judul buku"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.judul" class="mt-1 text-xs text-rose-600">{{ form.errors.judul }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Pengarang</label>
                        <input
                            v-model="form.pengarang"
                            type="text"
                            placeholder="Masukkan nama pengarang"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.pengarang" class="mt-1 text-xs text-rose-600">{{ form.errors.pengarang }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Penerbit</label>
                        <input
                            v-model="form.penerbit"
                            type="text"
                            placeholder="Masukkan nama penerbit"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.penerbit" class="mt-1 text-xs text-rose-600">{{ form.errors.penerbit }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Tahun</label>
                        <input
                            v-model="form.tahun"
                            type="text"
                            placeholder="Contoh: 2025"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.tahun" class="mt-1 text-xs text-rose-600">{{ form.errors.tahun }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Stok</label>
                        <input
                            v-model="form.stok"
                            type="number"
                            min="0"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.stok" class="mt-1 text-xs text-rose-600">{{ form.errors.stok }}</div>
                    </div>
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <Link
                        href="/books"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50"
                    >
                        Batal
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing || statusKode === 'terpakai'"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg disabled:opacity-50"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>