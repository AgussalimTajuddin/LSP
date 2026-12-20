# LSP-P1 SMKN 2 Kolaka

## Ringkasan untuk Agen atau Sesi Baru

Proyek ini adalah website Laravel modular untuk Lembaga Sertifikasi Profesi Pihak Pertama (LSP-P1) SMKN 2 Kolaka. Situs terinspirasi dari desain referensi finansial modern, tetapi seluruh konten dan menu disesuaikan dengan layanan sertifikasi kompetensi sekolah.

Lokasi proyek:

```text
E:\Project\lsp-p1-smkn2kolaka
```

Server lokal:

```text
http://127.0.0.1:8000
```

Perintah menjalankan:

```powershell
Set-Location "E:\Project\lsp-p1-smkn2kolaka"
php artisan serve --host=127.0.0.1 --port=8000
```

## Teknologi

- Laravel 13
- PHP 8.4
- Blade
- SQLite sebagai database Laravel bawaan bila diperlukan
- Firestore REST API melalui service account Firebase
- Google Auth dan Guzzle HTTP
- CSS inline terpisah pada setiap Blade view
- Lucide Icons

## Integrasi Firestore

Firebase Project ID:

```text
lsp-p1-smkn-2-kolaka
```

File kredensial rahasia:

```text
E:\Project\lsp-p1-smkn2kolaka\firebase\firebase-admin.json
```

Konfigurasi rahasia berada di `.env`:

```text
FIREBASE_PROJECT_ID=lsp-p1-smkn-2-kolaka
FIREBASE_CREDENTIALS=E:\Project\lsp-p1-smkn2kolaka\firebase\firebase-admin.json
```

File JSON tidak boleh dikomitkan. Folder `firebase/*.json` sudah ditambahkan ke `.gitignore`.

Implementasi Firestore:

- Service: `app/Services/FirestoreService.php`
- Koleksi: `applicants`
- Dokumen: `REG-LSP2K-<tahun>-<nomor urut>`
- Fungsi:
  - menyimpan pendaftaran
  - menghitung jumlah pendaftar
  - mencari berdasarkan nomor registrasi
  - mencari berdasarkan NISN
  - menghapus data uji

Konektivitas Firestore, penulisan, pembacaan, dan penghapusan uji sudah berhasil. Server menggunakan REST API karena ekstensi native `ext-grpc` tidak tersedia di Laragon.

## Struktur Halaman

Semua halaman modular memakai layout bersama:

- `resources/views/layouts/app.blade.php`
- `resources/views/pages/home.blade.php`
- `resources/views/pages/profil.blade.php`
- `resources/views/pages/skema.blade.php`
- `resources/views/pages/alur.blade.php`
- `resources/views/pages/layanan.blade.php`
- `resources/views/pages/faq.blade.php`

Route aktif:

| URL | Nama Route | Keterangan |
|---|---|---|
| `/` | `certification.index` | Landing page |
| `/profil` | `profil` | Profil dan struktur organisasi |
| `/skema-tuk` | `skema` | Skema serta lokasi TUK |
| `/syarat-alur` | `alur` | Persyaratan berkas dan enam tahap |
| `/layanan` | `layanan` | Pendaftaran, cek status, jadwal, unduhan |
| `/faq-kontak` | `faq` | FAQ dan kontak |

Fungsi POST:

| URL | Fungsi |
|---|---|
| `/pendaftaran` | Membuat dokumen pendaftar Firestore |
| `/lacak-status` | Mencari pendaftar berdasarkan NISN atau nomor registrasi |

## Dashboard Administrator

Panel admin tersedia melalui `/admin/login`. Dashboard memuat jumlah pendaftar, jumlah berkas yang perlu diverifikasi, daftar pendaftar berhalaman, dan form untuk memperbarui status yang langsung tersimpan di Firestore serta terlihat pada pelacakan asesi.

Siapkan database lokal lalu buat akun administrator dari terminal:

```powershell
php artisan migrate
php artisan admin:create
```

Perintah `admin:create` meminta nama, email, serta password minimal 12 karakter secara interaktif. Pendaftaran admin publik tidak tersedia; akun non-admin tidak dapat masuk ke panel. Status yang tersedia: Berkas diajukan, Sedang diverifikasi, Menunggu jadwal asesmen, Asesmen dijadwalkan, Asesmen selesai, Kompeten, Belum kompeten, dan Sertifikat diterbitkan.

Controller:

```text
app/Http/Controllers/CertificationController.php
```

## Konten dan Identitas

Organisasi: LSP-P1 SMKN 2 Kolaka  
Skema utama: Teknik Sepeda Motor — KKNI Level II  
TUK: Bengkel Teknik Sepeda Motor SMKN 2 Kolaka  
Asesor: Kabul Rachmad, S.Pd.  
Jam layanan: Senin–Jumat, 07.30–15.30 WITA

Struktur penting:

- Ketua Dewan Pengarah: Mustari Muhammad, S.Pd., MM
- Ketua LSP-P1: Sufah Koduku, S.Pd.
- Manager Mutu: Muh. Awal, S.Pd.
- Manager Sertifikasi: Darius Barung Galugu, S.Pd.
- Manager Administrasi: Kabul Rachmad, S.Pd.
- Komite Skema: Tim Teknik Sepeda Motor

Konten lengkap dibentuk dari situs blog asli dan harus dipertahankan, termasuk:

- Profil lembaga
- Tugas, kewenangan, dan ruang lingkup
- Kebijakan mutu
- Ketidakberpihakan
- Struktur organisasi
- Visi dan misi
- Skema dan TUK
- Checklist FR-APL-01 dan FR-APL-02
- Enam tahap sertifikasi
- Portal pendaftaran
- Pelacakan status
- Jadwal dan unduhan
- FAQ
- Kontak WhatsApp

## Tema Visual Saat Ini

- Gaya premium gelap: navy, teal, mint, dan emas
- Hero menggunakan `public/bg-hero.jpeg`
- Logo menggunakan `public/lsp-p1-logo.jpeg`
- Favicon menggunakan `public/favicon.jpeg`
- Header gelap dengan logo bundar, menu, pencarian, dan pill aksi
- Hero dua kolom dengan card glassmorphism
- Hero melengkung hanya pada pojok kanan bawah
- Seluruh konten dibungkus card utama di atas latar yang diburamkan
- Section layanan berisi kartu ringkas horizontal
- Card ringkasan memiliki header ikon dengan variasi warna
- Layout mobile-first dengan breakpoint sekitar 980px dan 640px

## Aset Penting

```text
public/bg-hero.jpeg
public/lsp-p1-logo.jpeg
public/favicon.jpeg
firebase/firebase-admin.json
```

## Status Fungsional

Sudah selesai:

- Proyek Laravel baru
- Modul halaman terpisah
- Layout header/footer bersama
- Tema visual modern
- Logo dan gambar hero
- Form pendaftaran tervalidasi
- Nomor registrasi otomatis
- Integrasi Firestore
- Pelacakan status dengan NISN atau nomor registrasi
- Checklist interaktif
- Tab layanan
- Navigasi responsif
- Dashboard admin dengan autentikasi dan pembatasan akses
- Daftar pendaftar, ringkasan statistik, dan pembaruan status Firestore

Belum final:

- Upload berkas FR-APL dan dokumen pendukung
- Pembuatan kartu registrasi PDF
- Unduhan formulir resmi yang sebenarnya
- Penjadwalan asesmen yang dapat dikelola admin
- Perbaikan visual berkelanjutan pada bagian profile dan service cards
- Rule Firestore dan IAM produksi yang ketat
- Deployment ke server/domain

## Konfigurasi Sebelum Deployment

Pastikan:

1. `firebase/firebase-admin.json` tersedia di server produksi.
2. `.env` produksi berisi Project ID dan path kredensial yang benar.
3. Service account memiliki izin Cloud Datastore/Firestore yang dibutuhkan.
4. Cloud Firestore API aktif.
5. Database Firestore sudah dibuat.
6. `APP_ENV=production`
7. `APP_DEBUG=false`
8. Jalankan:

```powershell
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Jangan pernah membagikan file service account, private key, atau isi JSON kredensial.
