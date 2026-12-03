<script setup>
import { Link } from '@inertiajs/vue3';
import { ref } from 'vue';

const sidebarOpen = ref(true);
</script>

<template>
    <div class="min-h-screen flex bg-[#f4f6f9] text-slate-800">
        <!-- Sidebar Gelap -->
        <aside
            v-if="sidebarOpen"
            class="w-64 shrink-0 bg-[#111827] text-slate-200 flex flex-col justify-between"
        >
            <div>
                <!-- Brand -->
                <div class="h-14 px-4 flex items-center gap-2.5 border-b border-slate-800 font-bold text-white text-base">
                    <span class="inline-flex h-7 w-7 items-center justify-center rounded bg-blue-600 text-xs font-extrabold">
                        P
                    </span>
                    <span>PerpusKu</span>
                </div>

                <!-- Profil -->
                <div class="px-4 py-3.5 border-b border-slate-800 flex items-center gap-3">
                    <div class="h-9 w-9 rounded-full bg-slate-700 flex items-center justify-center text-sm font-semibold text-white">
                        A
                    </div>
                    <div class="leading-tight">
                        <div class="text-sm font-semibold text-white">Admin Perpus</div>
                        <div class="text-xs text-slate-400">Petugas</div>
                    </div>
                </div>

                <!-- Menu -->
                <nav class="p-3 space-y-4 text-sm">
                    <div>
                        <div class="px-3 mb-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                            Manajemen Perpustakaan
                        </div>
                        <div class="space-y-1">
                            <Link
                                href="/books"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition"
                                :class="$page.url.startsWith('/books')
                                    ? 'bg-blue-600 text-white font-medium'
                                    : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                            >
                                <span>Data Buku</span>
                            </Link>
                            <Link
                                href="/members"
                                class="flex items-center gap-2.5 px-3 py-2 rounded-md transition"
                                :class="$page.url.startsWith('/members')
                                    ? 'bg-blue-600 text-white font-medium'
                                    : 'text-slate-300 hover:bg-slate-800 hover:text-white'"
                            >
                                <span>Data Anggota</span>
                            </Link>
                        </div>
                    </div>
                </nav>
            </div>

            <div class="p-3 border-t border-slate-800 text-xs text-slate-500">
                Sistem Informasi Perpustakaan
            </div>
        </aside>

        <!-- Wrapper Kanan -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Topbar -->
            <header class="h-14 bg-white border-b border-slate-200 px-5 flex items-center justify-between">
                <button
                    type="button"
                    @click="sidebarOpen = !sidebarOpen"
                    class="px-2.5 py-1.5 rounded border border-slate-200 text-slate-600 hover:bg-slate-100 text-sm font-medium"
                >
                    ☰
                </button>
                <div class="text-sm font-medium text-slate-700">
                    Admin Perpus
                </div>
            </header>

            <!-- Konten Halaman -->
            <main class="flex-1 p-6">
                <slot />
            </main>

            <!-- Footer -->
            <footer class="bg-white border-t border-slate-200 py-3 px-6 text-center text-xs text-slate-400">
                © 2026 PerpusKu
            </footer>
        </div>
    </div>
</template>