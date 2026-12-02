<script setup>
import { Link, usePage } from '@inertiajs/vue3';

const page = usePage();
</script>

<template>
    <div class="app-wrapper">
        <aside class="sidebar">
            <div class="brand">
                <div class="brand-icon">📚</div>
                <div>
                    <h2>Perpus<span>Digital</span></h2>
                    <small>Sistem Informasi Perpustakaan</small>
                </div>
            </div>

            <div class="menu-label">MENU UTAMA</div>

            <nav class="menu">
                <Link href="/members" class="menu-item"
                    :class="{ active: page.url.startsWith('/members') }">
                    <span>👥</span> Data Anggota
                </Link>
            </nav>

            <div class="sidebar-bottom">
                <div class="profile">
                    <div class="profile-icon">A</div>
                    <div>
                        <strong>Administrator</strong>
                        <small>Pengelola Perpustakaan</small>
                    </div>
                </div>
            </div>
        </aside>

        <div class="main-area">
            <header class="topbar">
                <div>
                    <h3>Perpustakaan Digital</h3>
                    <p>Selamat datang di sistem informasi perpustakaan</p>
                </div>
                <div class="topbar-badge">
                    <span class="status-dot"></span>
                    Sistem Aktif
                </div>
            </header>

            <main class="content">
                <slot />
            </main>

            <footer class="footer">
                © 2026 PerpusDigital. Sistem Informasi Perpustakaan.
            </footer>
        </div>
    </div>
</template>

<style>
* {
    box-sizing: border-box;
}

body {
    margin: 0;
    font-family: Inter, "Segoe UI", Arial, sans-serif;
    background: #f4f7fb;
    color: #1e293b;
}

.app-wrapper {
    min-height: 100vh;
}

.sidebar {
    width: 260px;
    background: #14213d;
    color: white;
    position: fixed;
    inset: 0 auto 0 0;
    padding: 28px 18px;
    display: flex;
    flex-direction: column;
    z-index: 10;
}

.brand {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 0 8px 32px;
    border-bottom: 1px solid #30405e;
}

.brand-icon {
    width: 45px;
    height: 45px;
    background: #2563eb;
    border-radius: 13px;
    display: grid;
    place-items: center;
    font-size: 23px;
}

.brand h2 {
    margin: 0;
    font-size: 19px;
}

.brand h2 span {
    color: #60a5fa;
}

.brand small,
.profile small {
    display: block;
    color: #a8b6cc;
    font-size: 11px;
    margin-top: 5px;
}

.menu-label {
    color: #8293ad;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1.5px;
    margin: 32px 10px 13px;
}

.menu {
    display: grid;
    gap: 8px;
}

.menu-item {
    color: #cbd5e1;
    text-decoration: none;
    padding: 14px 13px;
    border-radius: 10px;
    display: flex;
    gap: 12px;
    align-items: center;
    font-size: 14px;
    transition: .2s;
}

.menu-item:hover,
.menu-item.active {
    background: #2563eb;
    color: white;
}

.sidebar-bottom {
    margin-top: auto;
}

.profile {
    display: flex;
    align-items: center;
    gap: 11px;
    border-top: 1px solid #30405e;
    padding: 20px 5px 0;
    font-size: 13px;
}

.profile-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #3b82f6;
    display: grid;
    place-items: center;
    font-weight: bold;
}

.main-area {
    margin-left: 260px;
    min-height: 100vh;
    display: flex;
    flex-direction: column;
}

.topbar {
    min-height: 88px;
    padding: 17px 35px;
    background: white;
    border-bottom: 1px solid #e8edf4;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.topbar h3 {
    margin: 0;
    font-size: 18px;
}

.topbar p {
    color: #94a3b8;
    font-size: 12px;
    margin: 5px 0 0;
}

.topbar-badge {
    background: #ecfdf5;
    color: #047857;
    padding: 9px 13px;
    border-radius: 30px;
    font-size: 12px;
    font-weight: 600;
}

.status-dot {
    display: inline-block;
    width: 7px;
    height: 7px;
    background: #10b981;
    border-radius: 50%;
    margin-right: 5px;
}

.content {
    padding: 32px 35px;
    flex: 1;
}

.footer {
    padding: 20px 35px;
    color: #94a3b8;
    font-size: 12px;
    border-top: 1px solid #e8edf4;
    background: white;
}

@media (max-width: 760px) {
    .sidebar {
        width: 100%;
        height: auto;
        position: relative;
        padding: 15px;
    }

    .brand {
        padding-bottom: 12px;
    }

    .menu-label,
    .sidebar-bottom {
        display: none;
    }

    .menu {
        margin-top: 12px;
    }

    .menu-item {
        padding: 10px;
    }

    .main-area {
        margin-left: 0;
    }

    .topbar {
        padding: 16px;
    }

    .topbar-badge {
        display: none;
    }

    .content {
        padding: 18px 12px;
    }

    .footer {
        padding: 15px;
    }
}
</style>
