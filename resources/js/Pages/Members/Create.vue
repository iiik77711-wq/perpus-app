<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ref, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
});

const pratinjau = ref(null);

function pilihFoto(event) {
    const berkas = event.target.files[0];
    form.foto = berkas ?? null;
    pratinjau.value = berkas ? URL.createObjectURL(berkas) : null;
}

const statusNis = ref('');
let timerNis = null;
let permintaanNis = null;

async function periksaNis() {
    if (permintaanNis) {
        permintaanNis.abort();
    }

    permintaanNis = new AbortController();
    statusNis.value = 'memeriksa';

    try {
        const respons = await axios.get(route('members.cek-nis'), {
            params: {
                nis_nim: form.nis_nim.trim(),
            },
            signal: permintaanNis.signal,
        });

        statusNis.value = respons.data.tersedia ? 'tersedia' : 'terpakai';
    } catch (error) {
        if (axios.isCancel(error)) {
            return;
        }
        statusNis.value = 'gagal';
    }
}

watch(() => form.nis_nim, (nilai) => {
    clearTimeout(timerNis);

    if (!nilai || nilai.trim() === '') {
        if (permintaanNis) {
            permintaanNis.abort();
        }
        statusNis.value = '';
        return;
    }

    timerNis = setTimeout(periksaNis, 500);
});

onBeforeUnmount(() => {
    clearTimeout(timerNis);
    if (permintaanNis) {
        permintaanNis.abort();
    }
});

function submit() {
    form.post(route('members.store'));
}
</script>

<template>
    <AuthenticatedLayout>
        <div class="max-w-4xl mx-auto space-y-5">
            <div class="rounded-xl bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-4 text-white shadow-sm flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-xl font-bold">Tambah Anggota</h1>
                    <p class="text-xs text-blue-100 mt-0.5">Input data anggota dengan validasi NIS/NIM realtime (AJAX)</p>
                </div>
                <Link
                    href="/members"
                    class="bg-white/15 hover:bg-white/25 text-white text-sm font-medium px-3.5 py-2 rounded-lg transition"
                >
                    ← Kembali
                </Link>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-xl border border-slate-200 border-t-4 border-t-blue-600 shadow-sm p-6 space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama</label>
                        <input
                            v-model="form.nama"
                            type="text"
                            placeholder="Masukkan nama lengkap"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.nama" class="mt-1 text-xs text-rose-600">{{ form.errors.nama }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">NIS/NIM</label>
                        <input
                            v-model="form.nis_nim"
                            type="text"
                            placeholder="Contoh: 2024010"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="statusNis === 'memeriksa'" class="mt-1 text-xs text-slate-500">Memeriksa NIS/NIM...</div>
                        <div v-else-if="statusNis === 'tersedia'" class="mt-1 text-xs font-medium text-emerald-700">NIS/NIM ini tersedia.</div>
                        <div v-else-if="statusNis === 'terpakai'" class="mt-1 text-xs font-medium text-rose-600">
                            NIS/NIM ini sudah terdaftar. Gunakan nomor lain.
                        </div>
                        <div v-else-if="statusNis === 'gagal'" class="mt-1 text-xs text-amber-700">
                            Pemeriksaan otomatis gagal. Anda tetap dapat menyimpan; server akan memeriksa ulang.
                        </div>
                        <div v-if="form.errors.nis_nim" class="mt-1 text-xs text-rose-600">{{ form.errors.nis_nim }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">No. HP</label>
                        <input
                            v-model="form.no_hp"
                            type="text"
                            placeholder="Contoh: 081234567890"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:border-blue-600"
                        />
                        <div v-if="form.errors.no_hp" class="mt-1 text-xs text-rose-600">{{ form.errors.no_hp }}</div>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto (JPG/PNG, maks 2 MB)</label>
                        <input
                            type="file"
                            accept="image/png, image/jpeg"
                            @change="pilihFoto"
                            class="w-full text-sm text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        />
                        <div v-if="form.errors.foto" class="mt-1 text-xs text-rose-600">{{ form.errors.foto }}</div>
                    </div>
                </div>

                <div v-if="pratinjau" class="pt-1">
                    <div class="text-xs font-medium text-slate-500 mb-1.5">Pratinjau Foto</div>
                    <img :src="pratinjau" alt="Pratinjau foto" class="h-24 w-24 rounded-lg object-cover border border-slate-200" />
                </div>

                <div class="pt-3 border-t border-slate-100 flex items-center justify-end gap-2.5">
                    <Link
                        href="/members"
                        class="px-4 py-2 rounded-lg border border-slate-300 text-slate-700 text-sm font-medium hover:bg-slate-50"
                    >
                        Batal
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing || statusNis === 'terpakai'"
                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-5 py-2 rounded-lg disabled:opacity-50"
                    >
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </AuthenticatedLayout>
</template>