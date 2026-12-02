<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
    members: Object,
    search: String,
});

const keyword = ref(props.search ?? '');

function cari() {
    router.get('/members', { search: keyword.value }, {
        preserveState: true,
        replace: true,
    });
}

function hapus(id) {
    if (confirm('Yakin ingin menghapus anggota ini?')) {
        router.delete(`/members/${id}`);
    }
}
</script>

<template>
    <Head title="Data Anggota" />

    <AppLayout>
        <div class="dashboard">
            <div class="welcome">
                <div>
                    <span class="eyebrow">MANAJEMEN PERPUSTAKAAN</span>
                    <h1>Data Anggota</h1>
                    <p>Kelola dan pantau seluruh data anggota perpustakaan.</p>
                </div>
                <div class="welcome-icon">👥</div>
            </div>

            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">👥</div>
                    <div>
                        <p>Total Anggota</p>
                        <h2>{{ members.total }}</h2>
                        <small>Anggota terdaftar</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon green">📄</div>
                    <div>
                        <p>Halaman Saat Ini</p>
                        <h2>{{ members.current_page }}</h2>
                        <small>Dari {{ members.last_page }} halaman</small>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon orange">🔎</div>
                    <div>
                        <p>Hasil Ditampilkan</p>
                        <h2>{{ members.data.length }}</h2>
                        <small>Data pada halaman ini</small>
                    </div>
                </div>
            </div>

            <div v-if="$page.props.flash?.success" class="success-message">
                ✓ {{ $page.props.flash.success }}
            </div>

            <section class="table-card">
                <div class="table-heading">
                    <div>
                        <h2>Daftar Anggota</h2>
                        <p>Informasi lengkap anggota perpustakaan</p>
                    </div>
                    <Link href="/members/create" class="add-button">
                        ＋ Tambah Anggota
                    </Link>
                </div>

                <div class="toolbar">
                    <div class="search-box">
                        <span>⌕</span>
                        <input
                            v-model="keyword"
                            @keyup.enter="cari"
                            type="text"
                            placeholder="Cari nama atau NIS/NIM..."
                        >
                    </div>
                    <button @click="cari" class="search-button">Cari Data</button>
                </div>

                <div class="table-responsive">
                    <table>
                        <thead>
                            <tr>
                                <th>ANGGOTA</th>
                                <th>NIS / NIM</th>
                                <th>NOMOR HP</th>
                                <th>STATUS FOTO</th>
                                <th>AKSI</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="member in members.data" :key="member.id">
                                <td>
                                    <div class="member-info">
                                        <img
                                            v-if="member.foto"
                                            :src="`/storage/${member.foto}`"
                                            alt="Foto anggota"
                                            class="member-photo"
                                        >
                                        <div v-else class="member-placeholder">
                                            {{ member.nama?.charAt(0)?.toUpperCase() }}
                                        </div>
                                        <div>
                                            <strong>{{ member.nama }}</strong>
                                            <small>ID Anggota #{{ member.id }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="nis-badge">{{ member.nis_nim }}</span></td>
                                <td>{{ member.no_hp || '-' }}</td>
                                <td>
                                    <span v-if="member.foto" class="photo-status uploaded">● Tersedia</span>
                                    <span v-else class="photo-status empty">● Belum ada</span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <Link :href="`/members/${member.id}/edit`" class="edit-button">✎ Edit</Link>
                                        <button @click="hapus(member.id)" class="delete-button">🗑 Hapus</button>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="members.data.length === 0">
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div>📭</div>
                                        <h3>Belum Ada Data Anggota</h3>
                                        <p>Silakan tambahkan anggota pertama perpustakaan.</p>
                                        <Link href="/members/create" class="add-button">＋ Tambah Anggota</Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="pagination">
                    <span>
                        Menampilkan {{ members.from ?? 0 }}–{{ members.to ?? 0 }}
                        dari {{ members.total }} anggota
                    </span>
                    <div class="pagination-links">
                        <template v-for="(link, index) in members.links" :key="index">
                            <Link
                                v-if="link.url"
                                :href="link.url"
                                v-html="link.label"
                                :class="{ selected: link.active }"
                            />
                            <span v-else v-html="link.label" class="disabled-page" />
                        </template>
                    </div>
                </div>
            </section>
        </div>
    </AppLayout>
</template>

<style scoped>
.dashboard{max-width:1400px;margin:0 auto}
.welcome{display:flex;justify-content:space-between;align-items:center;margin-bottom:25px}
.eyebrow{color:#2563eb;font-size:10px;font-weight:800;letter-spacing:1.7px}
.welcome h1{font-size:27px;margin:7px 0;color:#172554;font-weight:750}
.welcome p{color:#8491a5;margin:0;font-size:13px}
.welcome-icon{width:58px;height:58px;border-radius:17px;display:grid;place-items:center;font-size:27px;background:#dbeafe}
.stats-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:18px;margin-bottom:25px}
.stat-card{display:flex;align-items:center;gap:16px;background:white;border:1px solid #edf0f5;border-radius:14px;padding:21px;box-shadow:0 4px 15px #1e325a09}
.stat-icon{width:49px;height:49px;border-radius:13px;display:grid;place-items:center;font-size:22px}
.stat-icon.blue{background:#dbeafe}.stat-icon.green{background:#dcfce7}.stat-icon.orange{background:#ffedd5}
.stat-card p{color:#8491a5;font-size:12px;margin:0 0 5px}
.stat-card h2{color:#172554;font-size:24px;margin:0}
.stat-card small{color:#a0aabc;font-size:10px}
.table-card{background:white;border:1px solid #edf0f5;border-radius:15px;box-shadow:0 5px 20px #1e325a0a;overflow:hidden}
.table-heading{display:flex;align-items:center;justify-content:space-between;padding:24px}
.table-heading h2{margin:0 0 6px;font-size:17px;color:#172554}
.table-heading p{margin:0;color:#94a3b8;font-size:12px}
.add-button{display:inline-flex;align-items:center;gap:7px;background:#2563eb;color:white;text-decoration:none;padding:11px 16px;border-radius:9px;font-size:12px;font-weight:650;transition:.2s}
.add-button:hover{background:#1d4ed8;transform:translateY(-1px)}
.toolbar{display:flex;gap:10px;padding:0 24px 20px}
.search-box{display:flex;align-items:center;gap:10px;border:1px solid #e2e8f0;border-radius:9px;padding:0 13px;max-width:390px;width:100%;color:#94a3b8}
.search-box input{width:100%;border:none;outline:none;padding:11px 0;font-size:12px;background:transparent;color:#334155}
.search-button{border:none;background:#172554;color:white;border-radius:9px;padding:0 19px;cursor:pointer;font-size:12px}
.table-responsive{overflow-x:auto}
table{width:100%;border-collapse:collapse;text-align:left;white-space:nowrap}
thead{background:#f8fafc}
th{color:#8491a5;font-size:10px;letter-spacing:.6px;font-weight:750;padding:15px 20px}
td{border-top:1px solid #f0f2f6;padding:14px 20px;font-size:12px;color:#64748b}
tbody tr:hover{background:#fafcff}
.member-info{display:flex;align-items:center;gap:11px}
.member-photo,.member-placeholder{width:41px;height:41px;border-radius:11px;object-fit:cover}
.member-placeholder{background:#dbeafe;color:#2563eb;display:grid;place-items:center;font-weight:800;font-size:16px}
.member-info strong{display:block;color:#334155;font-size:12px}
.member-info small{display:block;color:#a0aabc;font-size:10px;margin-top:4px}
.nis-badge{background:#eff6ff;color:#2563eb;padding:6px 9px;border-radius:6px;font-weight:650}
.photo-status{font-size:10px;font-weight:650}
.uploaded{color:#059669}.empty{color:#d97706}
.action-buttons{display:flex;gap:7px}
.edit-button,.delete-button{border:none;border-radius:7px;padding:8px 10px;text-decoration:none;font-size:10px;font-weight:650;cursor:pointer}
.edit-button{color:#2563eb;background:#eff6ff}
.delete-button{color:#dc2626;background:#fef2f2}
.empty-state{text-align:center;padding:45px 15px}
.empty-state div{font-size:38px}
.empty-state h3{color:#334155;font-size:15px}
.empty-state p{color:#94a3b8;font-size:12px;margin-bottom:18px}
.pagination{display:flex;align-items:center;justify-content:space-between;gap:15px;padding:18px 24px;border-top:1px solid #f0f2f6;color:#94a3b8;font-size:11px}
.pagination-links{display:flex;gap:5px;flex-wrap:wrap}
.pagination-links a,.disabled-page{padding:7px 10px;border-radius:6px;text-decoration:none;color:#64748b;background:#f8fafc}
.pagination-links a.selected{background:#2563eb;color:white}
.disabled-page{color:#cbd5e1}
.success-message{display:flex;gap:10px;align-items:center;background:#ecfdf5;color:#047857;border:1px solid #a7f3d0;border-radius:9px;padding:13px 16px;margin-bottom:20px;font-size:12px}
@media(max-width:850px){.stats-grid{grid-template-columns:1fr}.table-heading{align-items:flex-start;gap:15px;flex-direction:column}.pagination{align-items:flex-start;flex-direction:column}}
@media(max-width:500px){.welcome h1{font-size:22px}.toolbar{padding:0 14px 16px}.table-heading{padding:18px}th,td{padding:12px}}
/* Tampilan minimalis dan judul di tengah */
.welcome {
    justify-content: center;
    text-align: center;
    padding: 30px 15px;
    margin-bottom: 28px;
}
.welcome h1 {
    font-size: 36px;
    font-weight: 800;
    letter-spacing: -1px;
}
.welcome p {
    font-size: 14px;
    margin-top: 10px;
}
.welcome-icon {
    display: none;
}
.eyebrow {
    font-size: 11px;
    letter-spacing: 2px;
}
.table-card {
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, .04);
}
.table-heading {
    padding: 22px 24px;
}
</style>

