<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const sidebarOpen = ref(true);
const page = usePage();

const currentUrl = computed(() => page.url);

const menus = [
    { label: 'Dashboard', href: '/', icon: '▦' },
    { label: 'Data Buku', href: '/books', icon: '▤' },
    { label: 'Data Anggota', href: '/members', icon: '♙' },
];

const isActive = (href) => {
    if (href === '/') return currentUrl.value === '/';
    return currentUrl.value.startsWith(href);
};
</script>

<template>
    <div class="min-h-screen bg-[#f4f7fb] text-slate-800">
        <div class="flex min-h-screen">
            <!-- Sidebar -->
            <aside
                v-if="sidebarOpen"
                class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-[#111827] text-slate-300 shadow-xl lg:static lg:shadow-none"
            >
                <div class="flex h-16 items-center gap-3 border-b border-white/10 px-6">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-lg font-black text-white shadow-lg shadow-blue-600/30">
                        P
                    </div>
                    <div>
                        <div class="text-lg font-bold tracking-wide text-white">PerpusKu</div>
                        <div class="text-[10px] uppercase tracking-[.2em] text-slate-400">Library Management</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 border-b border-white/10 px-5 py-5">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full bg-gradient-to-br from-blue-400 to-indigo-600 text-lg font-bold text-white">
                        A
                    </div>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">Rizky Ramadhan</p>
                        <p class="text-xs text-slate-400">Administrator</p>
                    </div>
                    <span class="ml-auto h-2 w-2 rounded-full bg-emerald-400"></span>
                </div>

                <nav class="flex-1 space-y-2 px-4 py-6">
                    <p class="mb-3 px-3 text-[10px] font-bold uppercase tracking-[.18em] text-slate-500">
                        Menu Utama
                    </p>

                    <Link
                        v-for="menu in menus"
                        :key="menu.href"
                        :href="menu.href"
                        class="flex items-center gap-3 rounded-xl px-4 py-3 text-sm font-medium transition-all duration-200"
                        :class="isActive(menu.href)
                            ? 'bg-blue-600 text-white shadow-lg shadow-blue-900/30'
                            : 'text-slate-400 hover:bg-white/5 hover:text-white'"
                    >
                        <span class="flex h-6 w-6 items-center justify-center text-lg">{{ menu.icon }}</span>
                        <span>{{ menu.label }}</span>
                        <span v-if="isActive(menu.href)" class="ml-auto h-1.5 w-1.5 rounded-full bg-white"></span>
                    </Link>
                </nav>

                <div class="border-t border-white/10 px-5 py-5">
                    <p class="text-xs font-medium text-slate-400">PerpusKu</p>
                    <p class="mt-1 text-[11px] text-slate-600">Sistem Informasi Perpustakaan</p>
                    <p class="mt-3 text-[10px] text-slate-600">© 2026 PerpusKu</p>
                </div>
            </aside>

            <!-- Area kanan -->
            <div class="flex min-w-0 flex-1 flex-col">
                <!-- Topbar -->
                <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-slate-200/80 bg-white/95 px-4 shadow-sm backdrop-blur sm:px-7">
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="sidebarOpen = !sidebarOpen"
                            class="flex h-9 w-9 items-center justify-center rounded-lg border border-slate-200 text-slate-600 transition hover:bg-slate-100"
                            aria-label="Toggle sidebar"
                        >
                            ☰
                        </button>
                        <div>
                            <p class="text-sm font-semibold text-slate-800">Sistem Informasi Perpustakaan</p>
                            <p class="hidden text-[11px] text-slate-400 sm:block">Kelola perpustakaan dengan lebih mudah</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <div class="hidden text-right sm:block">
                            <p class="text-xs font-semibold text-slate-700">Rizky Ramadhan</p>
                            <p class="text-[10px] text-slate-400">Administrator</p>
                        </div>
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                            A
                        </div>
                    </div>
                </header>

                <!-- Konten -->
                <main class="w-full flex-1 p-4 sm:p-6 lg:p-8">
                    <slot />
                </main>

                <footer class="border-t border-slate-200 bg-white px-6 py-4 text-center text-xs text-slate-400">
                    © 2026 PerpusKu — Sistem Informasi Perpustakaan
                </footer>
            </div>
        </div>
    </div>
</template>

