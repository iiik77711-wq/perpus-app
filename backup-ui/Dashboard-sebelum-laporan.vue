<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { Head, Link } from '@inertiajs/vue3'

defineOptions({
    layout: AuthenticatedLayout,
})

defineProps({
    totalBooks: {
        type: Number,
        default: 0,
    },
    totalStock: {
        type: Number,
        default: 0,
    },
    totalMembers: {
        type: Number,
        default: 0,
    },
    outOfStock: {
        type: Number,
        default: 0,
    },
    recentBooks: {
        type: Array,
        default: () => [],
    },
})
</script>

<template>
    <Head title="Dashboard PerpusKu" />

    <div class="min-h-screen space-y-7 bg-slate-50 p-4 sm:p-6 lg:p-8">

        <!-- Header -->
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <p class="text-sm font-medium text-slate-500">
                    Halaman Utama
                </p>
                <h1 class="mt-1 text-2xl font-extrabold tracking-tight text-slate-800">
                    Dashboard
                </h1>
                <p class="mt-1 text-sm text-slate-500">
                    Ringkasan informasi perpustakaan.
                </p>
            </div>

            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-3 shadow-sm">
                <span class="h-2.5 w-2.5 rounded-full bg-green-500"></span>
                <span class="text-sm font-semibold text-slate-600">
                    Sistem PerpusKu Aktif
                </span>
            </div>
        </div>

        <!-- Welcome Banner -->
        <section class="relative overflow-hidden rounded-3xl bg-gradient-to-r from-blue-700 via-blue-600 to-indigo-600 p-6 text-white shadow-lg sm:p-9">
            <div class="relative z-10 max-w-2xl">
                <p class="mb-3 text-sm font-semibold uppercase tracking-widest text-blue-100">
                    Selamat Datang
                </p>

                <h2 class="text-2xl font-extrabold leading-tight sm:text-3xl">
                    Sistem Informasi Perpustakaan PerpusKu
                </h2>

                <p class="mt-3 max-w-xl text-sm leading-6 text-blue-100 sm:text-base">
                    Kelola data buku dan anggota perpustakaan dengan lebih mudah,
                    cepat, dan terorganisir melalui satu halaman dashboard.
                </p>

                <div class="mt-6 flex flex-wrap gap-3">
                    <Link
                        href="/books"
                        class="rounded-xl bg-white px-5 py-3 text-sm font-bold text-blue-700 shadow transition hover:bg-blue-50"
                    >
                        Kelola Data Buku
                    </Link>

                    <Link
                        href="/members"
                        class="rounded-xl border border-white/40 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10"
                    >
                        Data Anggota
                    </Link>
                </div>
            </div>

            <div class="absolute -right-10 -top-20 h-72 w-72 rounded-full bg-white/10"></div>
            <div class="absolute -bottom-32 right-36 h-64 w-64 rounded-full bg-white/10"></div>

            <div class="absolute right-10 top-1/2 hidden -translate-y-1/2 text-white/20 lg:block">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-40 w-40" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                </svg>
            </div>
        </section>

        <!-- Statistics -->
        <section>
            <div class="mb-4">
                <h3 class="text-lg font-bold text-slate-800">
                    Ringkasan Perpustakaan
                </h3>
                <p class="mt-1 text-sm text-slate-500">
                    Statistik data yang tersimpan di dalam sistem.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-4">

                <!-- Total Books -->
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Data Buku</p>
                            <h3 class="mt-3 text-3xl font-extrabold text-slate-800">
                                {{ totalBooks.toLocaleString('id-ID') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">Judul buku terdaftar</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-100 text-blue-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5S19.832 5.477 21 6.253v13C19.832 18.477 18.246 18 16.5 18s-3.332.477-4.5 1.253" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 h-1.5 rounded-full bg-blue-100">
                        <div class="h-1.5 w-3/4 rounded-full bg-blue-500"></div>
                    </div>
                </div>

                <!-- Total Stock -->
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Stok Buku</p>
                            <h3 class="mt-3 text-3xl font-extrabold text-slate-800">
                                {{ totalStock.toLocaleString('id-ID') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">Jumlah seluruh eksemplar</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 5.5A2.5 2.5 0 017.5 3H20v18H7.5A2.5 2.5 0 015 18.5v-13zM5 5.5v13M8 7h8M8 11h8" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 h-1.5 rounded-full bg-emerald-100">
                        <div class="h-1.5 w-3/4 rounded-full bg-emerald-500"></div>
                    </div>
                </div>

                <!-- Members -->
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Total Anggota</p>
                            <h3 class="mt-3 text-3xl font-extrabold text-slate-800">
                                {{ totalMembers.toLocaleString('id-ID') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">Anggota terdaftar</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-violet-100 text-violet-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0zm2 4a4 4 0 014 4v3m-3-15a4 4 0 010 6" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 h-1.5 rounded-full bg-violet-100">
                        <div class="h-1.5 w-3/4 rounded-full bg-violet-500"></div>
                    </div>
                </div>

                <!-- Out of Stock -->
                <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-medium text-slate-500">Stok Habis</p>
                            <h3 class="mt-3 text-3xl font-extrabold text-slate-800">
                                {{ outOfStock.toLocaleString('id-ID') }}
                            </h3>
                            <p class="mt-2 text-xs text-slate-400">Buku dengan stok nol</p>
                        </div>
                        <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-rose-100 text-rose-600">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.3 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.7 3.86a2 2 0 00-3.4 0z" />
                            </svg>
                        </div>
                    </div>
                    <div class="mt-5 h-1.5 rounded-full bg-rose-100">
                        <div class="h-1.5 w-1/4 rounded-full bg-rose-500"></div>
                    </div>
                </div>

            </div>
        </section>

        <!-- Recent Books -->
        <section class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
            <div class="flex flex-col justify-between gap-3 border-b border-slate-100 p-5 sm:flex-row sm:items-center">
                <div>
                    <h3 class="text-lg font-bold text-slate-800">
                        Buku Terbaru
                    </h3>
                    <p class="mt-1 text-sm text-slate-500">
                        Lima data buku terakhir yang ditambahkan.
                    </p>
                </div>

                <Link
                    href="/books"
                    class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
                >
                    Lihat Semua Buku
                    <span class="ml-2">→</span>
                </Link>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left">
                    <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-4 font-bold">No</th>
                            <th class="px-6 py-4 font-bold">Kode Buku</th>
                            <th class="px-6 py-4 font-bold">Judul Buku</th>
                            <th class="px-6 py-4 font-bold">Pengarang</th>
                            <th class="px-6 py-4 font-bold">Tahun</th>
                            <th class="px-6 py-4 font-bold">Stok</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100">
                        <tr
                            v-for="(book, index) in recentBooks"
                            :key="book.id"
                            class="transition hover:bg-slate-50"
                        >
                            <td class="px-6 py-4 text-sm text-slate-500">
                                {{ index + 1 }}
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-blue-600">
                                {{ book.kode_buku }}
                            </td>
                            <td class="px-6 py-4 text-sm font-semibold text-slate-800">
                                {{ book.judul }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ book.pengarang }}
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-600">
                                {{ book.tahun }}
                            </td>
                            <td class="px-6 py-4">
                                <span
                                    class="rounded-full px-3 py-1 text-xs font-bold"
                                    :class="book.stok > 0
                                        ? 'bg-emerald-100 text-emerald-700'
                                        : 'bg-rose-100 text-rose-700'"
                                >
                                    {{ book.stok }}
                                </span>
                            </td>
                        </tr>

                        <tr v-if="recentBooks.length === 0">
                            <td colspan="6" class="px-6 py-12 text-center">
                                <div class="text-3xl">📚</div>
                                <p class="mt-3 font-semibold text-slate-700">
                                    Belum ada data buku
                                </p>
                                <p class="mt-1 text-sm text-slate-500">
                                    Silakan tambahkan buku melalui menu Data Buku.
                                </p>
                                <Link
                                    href="/books/create"
                                    class="mt-4 inline-block rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700"
                                >
                                    Tambah Buku
                                </Link>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- Quick Access -->
        <section class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <Link
                href="/books/create"
                class="group flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:border-blue-200 hover:shadow-md"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-2xl">
                    📖
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-slate-800">Tambah Buku Baru</h4>
                    <p class="mt-1 text-sm text-slate-500">Masukkan koleksi buku ke sistem.</p>
                </div>
                <span class="text-xl text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600">→</span>
            </Link>

            <Link
                href="/members/create"
                class="group flex items-center gap-4 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm transition hover:border-violet-200 hover:shadow-md"
            >
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-violet-100 text-2xl">
                    👥
                </div>
                <div class="flex-1">
                    <h4 class="font-bold text-slate-800">Tambah Anggota Baru</h4>
                    <p class="mt-1 text-sm text-slate-500">Daftarkan anggota perpustakaan.</p>
                </div>
                <span class="text-xl text-slate-400 transition group-hover:translate-x-1 group-hover:text-violet-600">→</span>
            </Link>
        </section>

        <footer class="pb-3 text-center text-xs text-slate-400">
            © {{ new Date().getFullYear() }} PerpusKu. Sistem Informasi Perpustakaan.
        </footer>

    </div>
</template>
