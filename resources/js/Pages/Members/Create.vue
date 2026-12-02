<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { ref, onBeforeUnmount } from 'vue';

const form = useForm({
    nama: '',
    nis_nim: '',
    no_hp: '',
    foto: null,
});

const pratinjau = ref(null);

function pilihFoto(event) {
    const file = event.target.files[0];

    if (pratinjau.value) {
        URL.revokeObjectURL(pratinjau.value);
    }

    form.foto = file ?? null;
    pratinjau.value = file ? URL.createObjectURL(file) : null;
}

function submit() {
    form.post('/members', { forceFormData: true });
}

onBeforeUnmount(() => {
    if (pratinjau.value) URL.revokeObjectURL(pratinjau.value);
});
</script>

<template>
    <Head title="Tambah Anggota" />

    <AppLayout>
        <div class="page-container">
            <div class="page-heading">
                <div>
                    <span class="eyebrow">MANAJEMEN PERPUSTAKAAN</span>
                    <h1>Tambah Anggota</h1>
                    <p>Masukkan informasi anggota baru ke dalam sistem perpustakaan.</p>
                </div>
                <div class="heading-icon">👤</div>
            </div>

            <div class="form-card">
                <div class="card-heading">
                    <div class="card-icon">📝</div>
                    <div>
                        <h2>Formulir Anggota</h2>
                        <p>Lengkapi informasi berikut dengan benar.</p>
                    </div>
                </div>

                <div class="form-divider"></div>

                <form @submit.prevent="submit">
                    <div class="form-grid">
                        <div class="field">
                            <label for="nama">Nama Lengkap <span>*</span></label>
                            <input
                                id="nama"
                                v-model="form.nama"
                                type="text"
                                placeholder="Masukkan nama lengkap"
                                autocomplete="name"
                            >
                            <small v-if="form.errors.nama" class="error">{{ form.errors.nama }}</small>
                        </div>

                        <div class="field">
                            <label for="nis_nim">NIS / NIM <span>*</span></label>
                            <input
                                id="nis_nim"
                                v-model="form.nis_nim"
                                type="text"
                                placeholder="Contoh: 2026001"
                            >
                            <small v-if="form.errors.nis_nim" class="error">{{ form.errors.nis_nim }}</small>
                        </div>

                        <div class="field full-width">
                            <label for="no_hp">Nomor Handphone</label>
                            <input
                                id="no_hp"
                                v-model="form.no_hp"
                                type="tel"
                                placeholder="Contoh: 081234567890"
                                autocomplete="tel"
                            >
                            <small v-if="form.errors.no_hp" class="error">{{ form.errors.no_hp }}</small>
                        </div>

                        <div class="field full-width">
                            <label>Foto Anggota</label>
                            <div class="upload-area">
                                <div class="preview">
                                    <img v-if="pratinjau" :src="pratinjau" alt="Pratinjau foto">
                                    <span v-else>📷</span>
                                </div>
                                <div class="upload-info">
                                    <strong>Unggah foto anggota</strong>
                                    <p>Pilih foto dengan format JPG atau PNG, maksimal 2 MB.</p>
                                    <label for="foto" class="upload-button">Pilih Foto</label>
                                    <input
                                        id="foto"
                                        type="file"
                                        accept="image/jpeg,image/png"
                                        @change="pilihFoto"
                                    >
                                    <small v-if="form.foto" class="file-name">{{ form.foto.name }}</small>
                                    <small v-if="form.errors.foto" class="error">{{ form.errors.foto }}</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="required-note"><span>*</span> Wajib diisi</div>

                    <div class="form-actions">
                        <Link href="/members" class="back-button">← Kembali</Link>
                        <button type="submit" class="save-button" :disabled="form.processing">
                            {{ form.processing ? 'Menyimpan...' : '✓ Simpan Anggota' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AppLayout>
</template>

<style scoped>
.page-container {
    max-width: 1050px;
    margin: 0 auto;
    color: #1e293b;
}
.page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
}
.eyebrow {
    color: #2563eb;
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1.5px;
}
.page-heading h1 {
    margin: 8px 0 6px;
    color: #172554;
    font-size: 27px;
    font-weight: 750;
}
.page-heading p {
    margin: 0;
    color: #8491a5;
    font-size: 13px;
}
.heading-icon {
    width: 58px;
    height: 58px;
    display: grid;
    place-items: center;
    border-radius: 16px;
    background: #dbeafe;
    font-size: 27px;
}
.form-card {
    padding: 28px;
    background: white;
    border: 1px solid #e8edf4;
    border-radius: 16px;
    box-shadow: 0 5px 20px rgba(30, 50, 90, .05);
}
.card-heading {
    display: flex;
    align-items: center;
    gap: 13px;
}
.card-icon {
    width: 44px;
    height: 44px;
    display: grid;
    place-items: center;
    border-radius: 12px;
    background: #eff6ff;
    font-size: 20px;
}
.card-heading h2 {
    margin: 0 0 5px;
    color: #172554;
    font-size: 17px;
}
.card-heading p {
    margin: 0;
    color: #94a3b8;
    font-size: 12px;
}
.form-divider {
    height: 1px;
    background: #edf0f5;
    margin: 23px 0;
}
.form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px;
}
.field {
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 9px;
}
.full-width {
    grid-column: 1 / -1;
}
.field label {
    color: #334155;
    font-size: 13px;
    font-weight: 650;
}
.field label span,
.required-note span {
    color: #ef4444;
}
.field input:not([type="file"]) {
    width: 100%;
    min-height: 45px;
    padding: 11px 13px;
    border: 1px solid #dbe2ea;
    border-radius: 9px;
    outline: none;
    color: #334155;
    background: #fff;
    font-size: 13px;
    transition: .2s;
}
.field input:focus {
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
}
.field input::placeholder {
    color: #aab4c2;
}
.upload-area {
    display: flex;
    align-items: center;
    gap: 20px;
    padding: 20px;
    border: 1px dashed #b9c8dc;
    border-radius: 12px;
    background: #f8fbff;
}
.preview {
    width: 105px;
    height: 105px;
    flex-shrink: 0;
    display: grid;
    place-items: center;
    overflow: hidden;
    border-radius: 12px;
    background: #eaf1fb;
    color: #64748b;
    font-size: 35px;
}
.preview img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}
.upload-info strong {
    color: #334155;
    font-size: 13px;
}
.upload-info p {
    color: #94a3b8;
    font-size: 11px;
    margin: 6px 0 12px;
}
.upload-info input[type="file"] {
    display: none;
}
.upload-button {
    display: inline-block;
    padding: 9px 14px;
    border-radius: 8px;
    background: #eaf1ff;
    color: #2563eb !important;
    cursor: pointer;
    font-size: 11px !important;
    font-weight: 700;
}
.file-name {
    display: block;
    margin-top: 8px;
    color: #059669;
    font-size: 11px;
}
.error {
    color: #dc2626;
    font-size: 11px;
}
.required-note {
    margin-top: 20px;
    color: #94a3b8;
    font-size: 11px;
}
.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 23px;
    padding-top: 20px;
    border-top: 1px solid #edf0f5;
}
.back-button,
.save-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 42px;
    padding: 0 17px;
    border: 0;
    border-radius: 9px;
    text-decoration: none;
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
}
.back-button {
    color: #475569;
    background: #f1f5f9;
}
.save-button {
    color: white;
    background: #2563eb;
}
.save-button:hover {
    background: #1d4ed8;
}
.save-button:disabled {
    opacity: .6;
    cursor: not-allowed;
}
@media(max-width:650px) {
    .form-grid {
        grid-template-columns: 1fr;
    }
    .full-width {
        grid-column: auto;
    }
    .form-card {
        padding: 18px;
    }
    .page-heading h1 {
        font-size: 22px;
    }
    .upload-area {
        align-items: flex-start;
        flex-direction: column;
    }
    .form-actions {
        flex-direction: column-reverse;
    }
    .back-button,
    .save-button {
        width: 100%;
    }
}
/* Tampilan minimalis dan judul di tengah */
.page-heading {
    justify-content: center;
    text-align: center;
    padding: 25px 10px;
}
.page-heading h1 {
    font-size: 36px;
    font-weight: 800;
    letter-spacing: -1px;
}
.page-heading p {
    font-size: 14px;
    margin-top: 10px;
}
.heading-icon {
    display: none;
}
.eyebrow {
    font-size: 11px;
    letter-spacing: 2px;
}
.form-card {
    max-width: 850px;
    margin: 0 auto;
    border-radius: 12px;
    box-shadow: 0 2px 12px rgba(15, 23, 42, .04);
}
</style>


