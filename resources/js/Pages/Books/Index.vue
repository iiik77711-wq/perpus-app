<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ref, computed, watch, onBeforeUnmount } from 'vue';
import axios from 'axios';

const props = defineProps({
    books: Object,
    search: String,
});

const keyword = ref(props.search ?? '');
const hasilCari = ref(null);
const sedangMencari = ref(false);
const pesanError = ref('');

let timer = null;
let permintaan = null;

const daftarBuku = computed(() => hasilCari.value ?? props.books.data);
const totalStokTampil = computed(() =>
    daftarBuku.value.reduce((acc, item) => acc + (Number(item.stok) || 0), 0)
);
const jumlahTersedia = computed(() =>
    daftarBuku.value.filter((item) => Number(item.stok) > 0).length
);

async function ambilHasil() {
    if (permintaan) {
        permintaan.abort();
    }

    permintaan = new AbortController();
    sedangMencari.value = true;
    pesanError.value = '';

    try {
        const respons = await axios.get(route('books.search'), {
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
    if (confirm('Yakin ingin menghapus buku ini?')) {
        router.delete(route('books.destroy', id), {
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
                    <h1 class="text-2xl font-bold text-slate-900">Data Buku</h1>
                    <p class="text-sm text-slate-500">Kelola katalog dan pencarian langsung data buku perpustakaan</p>
                </div>
                <Link
                    href="/books/create"
                    class="inline-flex items-center gap-1.5 bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold px-4 py-2.5 rounded-lg shadow-sm"
                >
                    <span>+ Tambah Buku</span>
                </Link>
            </div>

            <!-- Kartu Statistik Berwarna -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-sky-500 to-blue-600 p-5 text-white shadow-sm">
                    <div class="text-3xl font-bold leading-none">{{ books.total ?? daftarBuku.length }}</div>
                    <div class="mt-2 text-sm font-medium text-sky-100">Total Judul Buku</div>
                    <div class="pointer-events-none absolute right-3 bottom-1 text-6xl font-black opacity-15">BK</div>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-emerald-500 to-green-600 p-5 text-white shadow-sm">
                    <div class="text-3xl font-bold leading-none">{{ totalStokTampil }}</div>
                    <div class="mt-2 text-sm font-medium text-emerald-100">Total Stok Tampil</div>
                    <div class="pointer-events-none absolute right-3 bottom-1 text-6xl font-black opacity-15">STK</div>
                </div>

                <div class="relative overflow-hidden rounded-xl bg-gradient-to-r from-amber-400 to-yellow-500 p-5 text-white shadow-sm">
                    <div class="text-3xl font-bold leading-none">{{ jumlahTersedia }}</div>
                    <div class="mt-2 text-sm font-medium text-amber-50">Buku Stok Tersedia</div>
                    <div class="pointer-events-none absolute right-3 bottom-1 text-6xl font-black opacity-15">OK</div>
                </div>
            </div>

            <div v-if="$page.props.flash?.success" class="rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-2.5 text-sm text-emerald-800">
                {{ $page.props.flash.success }}
            </div>

            <!-- Card Tabel -->
            <div class="bg-white rounded-xl border border-slate-200 border-t-4 border-t-blue-600 shadow-sm p-5 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-slate-800">Daftar Buku</h2>

                    <div class="flex items-center gap-2">
                        <label for="cari-buku" class="text-sm text-slate-600">Cari:</label>
                        <input
                            id="cari-buku"
                            v-model="keyword"
                            type="text"
                            placeholder="Judul, pengarang, penerbit..."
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
                                <th class="py-3 px-3">Kode</th>
                                <th class="py-3 px-3">Judul</th>
                                <th class="py-3 px-3">Pengarang</th>
                                <th class="py-3 px-3">Penerbit</th>
                                <th class="py-3 px-3">Tahun</th>
                                <th class="py-3 px-3">Stok</th>
                                <th class="py-3 px-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            <tr v-for="(book, idx) in daftarBuku" :key="book.id" class="hover:bg-slate-50">
                                <td class="py-3 px-3 text-slate-600">{{ idx + 1 }}</td>
                                <td class="py-3 px-3 font-mono text-xs text-slate-700">{{ book.kode_buku }}</td>
                                <td class="py-3 px-3 font-semibold text-slate-900">{{ book.judul }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ book.pengarang }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ book.penerbit ?? '-' }}</td>
                                <td class="py-3 px-3 text-slate-700">{{ book.tahun ?? '-' }}</td>
                                <td class="py-3 px-3">
                                    <span
                                        class="inline-block rounded-full px-2.5 py-0.5 text-xs font-semibold text-white"
                                        :class="book.stok > 0 ? 'bg-emerald-500' : 'bg-rose-500'"
                                    >
                                        {{ book.stok > 0 ? `${book.stok} Tersedia` : 'Habis' }}
                                    </span>
                                </td>
                                <td class="py-3 px-3 text-center whitespace-nowrap">
                                    <Link
                                        :href="`/books/${book.id}/edit`"
                                        class="inline-flex items-center justify-center h-7 px-2.5 rounded bg-amber-400 hover:bg-amber-500 text-white text-xs font-semibold mr-1.5"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="hapus(book.id)"
                                        class="inline-flex items-center justify-center h-7 px-2.5 rounded bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold"
                                    >
                                        Hapus
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="daftarBuku.length === 0">
                                <td colspan="8" class="py-6 px-3 text-center text-slate-500">
                                    {{ keyword.trim() !== '' ? 'Tidak ada buku yang ditemukan.' : 'Belum ada data buku.' }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="hasilCari === null && books.links" class="pt-2 flex flex-wrap gap-1.5 text-sm">
                    <template v-for="link in books.links" :key="link.label">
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