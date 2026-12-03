<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    members: Object,
    search: String,
});

const keyword = ref(props.search ?? '');
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');

let timer = null;
let permintaan = null;

const daftarAnggota = computed(() => hasilCari.value ?? props.members.data);
const jumlahBerfoto = computed(() => daftarAnggota.value.filter((item) => Boolean(item.foto)).length);

async function ambilHasil() {
    if (permintaan) {
        permintaan.abort();
    }

    permintaan = new AbortController();
    sedangMencari.value = true;
    pesanError.value = '';

    try {
        const respons = await axios.get(route('members.search'), {
            params: { q: keyword.value.trim() },
            signal: permintaan.signal,
        });

        hasilCari.value = respons.data;
        sedangMencari.value = false;
    } catch (error) {
        if (axios.isCancel(error)) {
            return;
        }
        sedangMencari.value = false;
        pesanError.value = 'Pencarian gagal. Muat ulang halaman, lalu coba lagi.';
    }
}

watch(keyword, (nilai) => {
    clearTimeout(timer);

    if (nilai.trim() === '') {
        if (permintaan) {
            permintaan.abort();
        }
        hasilCari.value = null;
        sedangMencari.value = false;
        pesanError.value = '';
        return;
    }

    timer = setTimeout(ambilHasil, 300);
});

function hapus(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(route('members.destroy', id), {
            onSuccess: () => {
                if (keyword.value.trim() !== '') {
                    ambilHasil();
                }
            },
        });
    }
}

onBeforeUnmount(() => {
    clearTimeout(timer);
    if (permintaan) {
        permintaan.abort();
    }
});
</script>

<template>
    <AuthenticatedLayout>
        <div class="space-y-5">
            <!-- Judul Halaman & Tombol Aksi -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">Data Anggota</h1>
                    <p class="text-sm text-slate-500">Kelola data anggota dan pencarian langsung berdasarkan nama atau NIS/NIM</p>
                </div>
                <Link
                    href="/members/create"
                    class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-sm"
                >
                    <span>+ Tambah Anggota</span>
                </Link>
            </div>

            <!-- Kartu Statistik Berwarna -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 p-5 text-white shadow-sm">
                    <div class="text-3xl font-bold leading-none">{{ members.total ?? daftarAnggota.length }}</div>
                    <div class="mt-2 text-sm font-medium text-sky-100">Total Anggota</div>
                    <div class="pointer-events-none absolute right-3 bottom-1 text-6xl font-black opacity-15">AGT</div>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-blue-600 to-indigo-700 p-5 text-white shadow-sm">
                    <div class="text-3xl font-bold leading-none">{{ daftarAnggota.length }}</div>
                    <div class="mt-2 text-sm font-medium text-blue-100">Ditampilkan Saat Ini</div>
                    <div class="pointer-events-none absolute right-3 bottom-1 text-6xl font-black opacity-15">LIST</div>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 p-5 text-white shadow-sm">
                    <div class="text-3xl font-bold leading-none">{{ jumlahBerfoto }}</div>
                    <div class="mt-2 text-sm font-medium text-emerald-100">Anggota Berfoto</div>
                    <div class="pointer-events-none absolute right-3 bottom-1 text-6xl font-black opacity-15">IMG</div>
                </div>
            </div>

            <div v-if="$page.props.flash?.success" class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-800">
                {{ $page.props.flash.success }}
            </div>

            <!-- Card Tabel -->
            <div class="bg-white rounded-xl border border-slate-200 border-t-4 border-t-blue-600 shadow-sm p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-slate-800">Daftar Anggota</h2>

                    <div class="flex items-center gap-2">
                        <label for="cari-anggota" class="text-sm text-slate-600">Cari:</label>
                        <input
                            id="cari-anggota"
                            v-model="keyword"
                            type="text"
                            placeholder="Nama atau NIS/NIM..."
                            class="w-64 border border-slate-300 rounded-md px-3 py-1.5 text-sm focus:outline-none focus:border-blue-500"
                        />
                        <span v-if="sedangMencari" class="text-xs text-slate-500">Mencari...</span>
                    </div>
                </div>

                <div v-if="pesanError" class="rounded-md bg-red-50 border border-red-200 px-3 py-2 text-sm text-red-600">
                    {{ pesanError }}
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left text-sm">
                        <thead>
                            <tr class="border-y border-slate-200 bg-slate-50/70 text-slate-800 font-semibold">
                                <th class="py-3 px-3">No</th>
                                <th class="py-3 px-3">Foto</th>
                                <th class="py-3 px-3">NIS/NIM</th>
                                <th class="py-3 px-3">Nama</th>
                                <th class="py-3 px-3">No. HP</th>
                                <th class="py-3 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr v-for="(member, idx) in daftarAnggota" :key="member.id" class="hover:bg-slate-50">
                                <td class="py-3 px-3 text-slate-600">{{ idx + 1 }}</td>
                                <td class="py-3 px-3">
                                    <img
                                        v-if="member.foto"
                                        :src="`/storage/${member.foto}`"
                                        alt="Foto anggota"
                                        class="h-10 w-10 rounded-md object-cover border border-slate-200"
                                    />
                                    <span v-else class="text-slate-400">-</span>
                                </td>
                                <td class="py-3 px-3 font-mono text-xs text-slate-700">{{ member.nis_nim }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ member.nama }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ member.no_hp ?? '-' }}</td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <Link
                                        :href="`/members/${member.id}/edit`"
                                        class="inline-flex items-center justify-center h-7 px-2.5 rounded bg-amber-400 hover:bg-amber-500 text-white text-xs font-semibold mr-1.5"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="hapus(member.id)"
                                        class="inline-flex items-center justify-center h-7 px-2.5 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold"
                                    >
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="daftarAnggota.length === 0">
                                <td colspan="6" class="py-6 px-3 text-center text-slate-500">
                                    {{ keyword.trim() !== '' ? 'Tidak ada anggota yang ditemukan.' : 'Belum ada data anggota.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="hasilCari === null && members.links" class="pt-2 flex flex-wrap gap-1.5 text-sm">
                    <template v-for="link in members.links" :key="link.label">
                        <Link
                            v-if="link.url"
                            :href="link.url"
                            v-html="link.label"
                            class="px-3 py-1 rounded border text-slate-700 hover:bg-slate-100"
                            :class="{ 'bg-blue-600 text-white border-blue-600 font-semibold': link.active }"
                        />
                        <span v-else v-html="link.label" class="px-3 py-1 text-slate-400" />
                    </template>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>