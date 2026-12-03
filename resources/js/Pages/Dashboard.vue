<script setup>
import { ref, computed } from 'vue'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineOptions({
    layout: AuthenticatedLayout,
})

const props = defineProps({
    totalBooks: { type: Number, default: 0 },
    totalStock: { type: Number, default: 0 },
    totalMembers: { type: Number, default: 0 },
    availableBooks: { type: Number, default: 0 },
    outOfStock: { type: Number, default: 0 },
    recentBooks: { type: Array, default: () => [] },
})

const searchInput = ref('')
const statusInput = ref('semua')
const appliedSearch = ref('')
const appliedStatus = ref('semua')

const formatNumber = (number) => {
    return Number(number || 0).toLocaleString('id-ID')
}

const filteredBooks = computed(() => {
    return props.recentBooks.filter((book) => {
        const keyword = appliedSearch.value.toLowerCase()

        const cocokKata = !keyword ||
            String(book.judul || '').toLowerCase().includes(keyword) ||
            String(book.kode_buku || '').toLowerCase().includes(keyword) ||
            String(book.pengarang || '').toLowerCase().includes(keyword) ||
            String(book.penerbit || '').toLowerCase().includes(keyword)

        let cocokStatus = true

        if (appliedStatus.value === 'tersedia') {
            cocokStatus = Number(book.stok) > 0
        } else if (appliedStatus.value === 'habis') {
            cocokStatus = Number(book.stok) === 0
        }

        return cocokKata && cocokStatus
    })
})

const tampilkan = () => {
    appliedSearch.value = searchInput.value.trim()
    appliedStatus.value = statusInput.value
}

const resetFilter = () => {
    searchInput.value = ''
    statusInput.value = 'semua'
    appliedSearch.value = ''
    appliedStatus.value = 'semua'
}
</script>

<template>
    <Head title="Laporan Perpustakaan" />

    <div class="min-h-screen bg-[#f3f5f9] p-4 sm:p-6 lg:p-7">

        <!-- JUDUL HALAMAN -->
        <div class="mb-6">
            <h1 class="text-2xl font-semibold text-slate-800 sm:text-3xl">
                Laporan Perpustakaan
            </h1>
            <p class="mt-1 text-sm text-slate-500 sm:text-base">
                Rekap data buku, stok, dan anggota perpustakaan
            </p>
        </div>

        <!-- KARTU STATISTIK -->
        <div class="mb-7 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-5">

            <!-- Total Buku -->
            <div class="relative overflow-hidden rounded-xl bg-[#2185c5] p-5 text-white shadow-md">
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold">{{ formatNumber(totalBooks) }}</h2>
                    <p class="mt-1 text-sm font-medium">Jumlah Data Buku</p>
                </div>
                <svg class="absolute right-4 top-4 h-16 w-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 5.5A2.5 2.5 0 016.5 3H20v18H6.5A2.5 2.5 0 014 18.5v-13zM4 5.5v13M8 7h8M8 11h8M8 15h5"/>
                </svg>
            </div>

            <!-- Total Stok -->
            <div class="relative overflow-hidden rounded-xl bg-[#1749df] p-5 text-white shadow-md">
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold">{{ formatNumber(totalStock) }}</h2>
                    <p class="mt-1 text-sm font-medium">Total Stok Buku</p>
                </div>
                <svg class="absolute right-4 top-4 h-16 w-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zM3 9h18M7 15h4"/>
                </svg>
            </div>

            <!-- Anggota -->
            <div class="relative overflow-hidden rounded-xl bg-[#159b37] p-5 text-white shadow-md">
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold">{{ formatNumber(totalMembers) }}</h2>
                    <p class="mt-1 text-sm font-medium">Total Anggota</p>
                </div>
                <svg class="absolute right-4 top-4 h-16 w-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 4a4 4 0 014 4v3"/>
                </svg>
            </div>

            <!-- Stok Tersedia -->
            <div class="relative overflow-hidden rounded-xl bg-[#df9d08] p-5 text-white shadow-md">
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold">{{ formatNumber(availableBooks) }}</h2>
                    <p class="mt-1 text-sm font-medium">Buku Tersedia</p>
                </div>
                <svg class="absolute right-4 top-4 h-16 w-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/>
                </svg>
            </div>

            <!-- Stok Habis -->
            <div class="relative overflow-hidden rounded-xl bg-[#dc3545] p-5 text-white shadow-md">
                <div class="relative z-10">
                    <h2 class="text-3xl font-bold">{{ formatNumber(outOfStock) }}</h2>
                    <p class="mt-1 text-sm font-medium">Buku Stok Habis</p>
                </div>
                <svg class="absolute right-4 top-4 h-16 w-16 text-white/20" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z"/>
                </svg>
            </div>
        </div>

        <!-- PANEL LAPORAN -->
        <section class="overflow-hidden rounded-xl border-t-4 border-blue-600 bg-white shadow-sm">

            <!-- JUDUL PANEL -->
            <div class="flex items-center gap-3 border-b border-slate-200 px-5 py-4">
                <svg class="h-6 w-6 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 19V9m5 10V5m5 14v-7m5 7V3"/>
                </svg>
                <h2 class="text-lg font-semibold text-slate-800">
                    Laporan Data Buku
                </h2>
            </div>

            <!-- FILTER -->
            <div class="p-5">
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Status Stok
                        </label>
                        <select
                            v-model="statusInput"
                            class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        >
                            <option value="semua">Semua Status</option>
                            <option value="tersedia">Tersedia</option>
                            <option value="habis">Stok Habis</option>
                        </select>
                    </div>

                    <div class="md:col-span-1 xl:col-span-2">
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Cari Buku
                        </label>
                        <input
                            v-model="searchInput"
                            @keyup.enter="tampilkan"
                            type="text"
                            placeholder="Cari judul, kode buku, pengarang..."
                            class="w-full rounded-md border border-slate-300 px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                        />
                    </div>
                </div>

                <!-- TOMBOL FILTER -->
                <div class="mt-4 flex flex-wrap gap-2">
                    <button
                        @click="tampilkan"
                        class="inline-flex items-center gap-2 rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-blue-700"
                    >
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="7"/>
                            <path stroke-linecap="round" d="m16 16 4 4"/>
                        </svg>
                        Tampilkan
                    </button>

                    <button
                        @click="resetFilter"
                        class="rounded-md bg-slate-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-slate-600"
                    >
                        Reset
                    </button>

                    <Link
                        href="/books/create"
                        class="inline-flex items-center gap-2 rounded-md bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-emerald-700"
                    >
                        + Tambah Buku
                    </Link>
                </div>

                <p class="mt-3 text-sm text-slate-500">
                    Menampilkan {{ filteredBooks.length }} data buku berdasarkan filter.
                </p>
            </div>

            <!-- TABEL -->
            <div class="overflow-x-auto px-5 pb-5">
                <table class="w-full min-w-[850px] border-collapse text-left text-sm">
                    <thead>
                        <tr class="bg-slate-100 text-slate-800">
                            <th class="border border-slate-300 px-4 py-3 font-bold">No</th>
                            <th class="border border-slate-300 px-4 py-3 font-bold">Kode Buku</th>
                            <th class="border border-slate-300 px-4 py-3 font-bold">Judul Buku</th>
                            <th class="border border-slate-300 px-4 py-3 font-bold">Pengarang</th>
                            <th class="border border-slate-300 px-4 py-3 font-bold">Penerbit</th>
                            <th class="border border-slate-300 px-4 py-3 text-center font-bold">Tahun</th>
                            <th class="border border-slate-300 px-4 py-3 text-center font-bold">Stok</th>
                            <th class="border border-slate-300 px-4 py-3 text-center font-bold">Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        <tr
                            v-for="(book, index) in filteredBooks"
                            :key="book.id"
                            class="transition hover:bg-blue-50"
                        >
                            <td class="border border-slate-200 px-4 py-3 text-slate-600">
                                {{ index + 1 }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 font-semibold text-blue-700">
                                {{ book.kode_buku }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 font-semibold text-slate-800">
                                {{ book.judul }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 text-slate-700">
                                {{ book.pengarang }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 text-slate-700">
                                {{ book.penerbit }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 text-center text-slate-700">
                                {{ book.tahun }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 text-center font-semibold">
                                {{ book.stok }}
                            </td>
                            <td class="border border-slate-200 px-4 py-3 text-center">
                                <span
                                    v-if="Number(book.stok) > 0"
                                    class="inline-block rounded-md bg-emerald-100 px-3 py-1 text-xs font-bold text-emerald-700"
                                >
                                    Tersedia
                                </span>
                                <span
                                    v-else
                                    class="inline-block rounded-md bg-red-100 px-3 py-1 text-xs font-bold text-red-700"
                                >
                                    Habis
                                </span>
                            </td>
                        </tr>

                        <tr v-if="filteredBooks.length === 0">
                            <td colspan="8" class="border border-slate-200 px-4 py-12 text-center">
                                <div class="text-4xl">📚</div>
                                <p class="mt-3 font-semibold text-slate-700">
                                    Data buku tidak ditemukan
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Silakan ubah kata pencarian atau filter status.
                                </p>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- AKSES CEPAT -->
        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
            <Link
                href="/books"
                class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-md"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 text-2xl">
                    📚
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800">Manajemen Buku</h3>
                    <p class="mt-1 text-sm text-slate-500">Lihat dan kelola seluruh koleksi buku.</p>
                </div>
                <span class="ml-auto text-xl text-slate-400">→</span>
            </Link>

            <Link
                href="/members"
                class="flex items-center gap-4 rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:border-blue-300 hover:shadow-md"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-violet-100 text-2xl">
                    👥
                </div>
                <div>
                    <h3 class="font-semibold text-slate-800">Data Anggota</h3>
                    <p class="mt-1 text-sm text-slate-500">Lihat dan kelola anggota perpustakaan.</p>
                </div>
                <span class="ml-auto text-xl text-slate-400">→</span>
            </Link>
        </div>

        <footer class="py-6 text-center text-xs text-slate-400">
            © {{ new Date().getFullYear() }} PerpusKu — Sistem Informasi Perpustakaan
        </footer>
    </div>
</template>
