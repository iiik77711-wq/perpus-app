<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div class="app-wrapper">
        <aside class="sidebar">
            <Link href="/members" class="brand">
                <div class="brand-icon">P</div>
                <span>Perpustakaan</span>
            </Link>

            <div class="menu-label">MENU</div>

            <nav>
                <Link href="/members" class="menu-item" :class="{ active: page.url.startsWith('/members') }">
                    <span>▦</span>
                    Data Anggota
                </Link>
            </nav>

            <div class="sidebar-bottom">
                <span>© 2026 Perpustakaan</span>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <span>Sistem Informasi Perpustakaan</span>
                <span class="status"><i></i> Sistem Aktif</span>
            </header>

            <main class="content">
                <slot />
            </main>
        </div>
    </div>
</template>

<style>
* { box-sizing: border-box; }
body {
    margin: 0;
    font-family: Inter, "Segoe UI", Arial, sans-serif;
    background: #f8fafc;
    color: #1e293b;
}
.sidebar {
    width: 235px;
    position: fixed;
    inset: 0 auto 0 0;
    padding: 25px 17px;
    background: white;
    border-right: 1px solid #e8edf4;
    display: flex;
    flex-direction: column;
}
.brand {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 5px 8px 28px;
    color: #172554;
    text-decoration: none;
    font-size: 17px;
    font-weight: 750;
}
.brand-icon {
    width: 37px;
    height: 37px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    color: white;
    background: #2563eb;
    font-size: 18px;
}
.menu-label {
    margin: 18px 10px 12px;
    color: #94a3b8;
    font-size: 10px;
    font-weight: 750;
    letter-spacing: 1.5px;
}
.menu-item {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px;
    border-radius: 9px;
    color: #64748b;
    text-decoration: none;
    font-size: 13px;
}
.menu-item:hover, .menu-item.active {
    color: #2563eb;
    background: #eff6ff;
}
.sidebar-bottom {
    margin-top: auto;
    padding: 15px 8px 0;
    border-top: 1px solid #edf0f5;
    color: #a0aabc;
    font-size: 10px;
}
.main-area {
    min-height: 100vh;
    margin-left: 235px;
    display: flex;
    flex-direction: column;
}
.topbar {
    height: 65px;
    padding: 0 30px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: white;
    border-bottom: 1px solid #e8edf4;
    color: #64748b;
    font-size: 12px;
}
.status {
    color: #059669;
    font-size: 11px;
}
.status i {
    display: inline-block;
    width: 7px;
    height: 7px;
    margin-right: 5px;
    border-radius: 50%;
    background: #10b981;
}
.content {
    flex: 1;
    padding: 25px 30px;
}
@media(max-width:760px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 12px;
    }
    .brand { padding-bottom: 10px; }
    .menu-label, .sidebar-bottom { display: none; }
    .main-area { margin-left: 0; }
    .topbar { padding: 0 15px; }
    .content { padding: 18px 12px; }
}
</style>
