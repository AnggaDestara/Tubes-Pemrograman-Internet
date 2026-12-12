# Sistem Karyawan

Sistem informasi kenaikan jabatan untuk **dosen dan tenaga pendidik** Program Studi **Pendidikan Ilmu Komputer**.
Data persyaratan kenaikan jabatan disiapkan di dalam sistem, lalu sistem menghitung **persentase progres**
setiap dosen (contoh: *"Anda telah menyelesaikan 60% persyaratan kenaikan jabatan"*) dan mengirim
**notifikasi** ketika seluruh syarat sudah terpenuhi.

---

## Daftar Isi

1. [Latar belakang](#latar-belakang)
2. [Fitur utama](#fitur-utama)
3. [Tampilan sistem](#tampilan-sistem)
4. [Peran pengguna dan akun demo](#peran-pengguna-dan-akun-demo)
5. [Teknologi](#teknologi)
6. [Instalasi](#instalasi)
7. [Alur kerja dan cara hitung progres](#alur-kerja-dan-cara-hitung-progres)
8. [Dokumentasi fungsi](#dokumentasi-fungsi)

---

## Latar belakang

Sistem yang ada sebelumnya belum sepenuhnya memberi informasi tentang persyaratan kenaikan jabatan.
Akibatnya, dosen yang sebenarnya sudah memenuhi syarat bisa tidak mendapat kabar. Sistem Karyawan
menyatukan data persyaratan, pencatatan kinerja, progres, dan pengajuan dalam satu aplikasi web yang bisa
dibuka kapan saja dan di mana saja.

## Fitur utama

- **Login berbasis peran** dengan halaman berbeda untuk Admin, Dosen, Pimpinan, dan Guest.
- **Identitas program studi** (nama dan singkatan) diatur lewat konfigurasi dan tampil di navigasi, beranda, dashboard, dan footer.
- **Pengelolaan data** (tambah, lihat, ubah, hapus): akun/karyawan, jabatan, syarat kenaikan, kinerja, dokumen.
- **Tema merah marun** dengan tampilan responsif.
- **Persentase progres** per dosen menuju jenjang jabatan berikutnya, lengkap dengan rincian per syarat.
- **Notifikasi otomatis**: progres terbaru, status layak naik jabatan, pengajuan baru, dan keputusan pimpinan.
- **Pengajuan kenaikan jabatan** oleh dosen, **verifikasi** (setuju/tolak) oleh pimpinan.
- **Unggah dokumen pendukung** (PDF, gambar, Word, maksimal 5 MB).
- **Halaman informasi publik** berisi persyaratan tiap jenjang, terbuka tanpa login.

## Tampilan sistem

Tema merah marun dengan tampilan responsif. Berikut tangkapan layar tiap peran pengguna.

### Halaman Publik (Guest)

**Beranda**

<p align="center"><img src="docs/screenshots/01-beranda.png" alt="Beranda" width="90%"></p>

_Halaman depan yang bisa dibuka siapa saja tanpa login. Menampilkan ringkasan sistem, daftar jenjang jabatan, dan alur kenaikan jabatan dari penyiapan syarat sampai keputusan pimpinan._

**Informasi Kenaikan Jabatan**

<p align="center"><img src="docs/screenshots/02-informasi-publik.png" alt="Informasi Kenaikan Jabatan" width="90%"></p>

_Persyaratan angka kredit tiap jenjang jabatan per kategori (Pendidikan, Penelitian, Pengabdian, Penunjang) beserta totalnya, supaya dosen tahu target yang harus dicapai._

**Halaman Login**

<p align="center"><img src="docs/screenshots/03-login.png" alt="Halaman Login" width="90%"></p>

_Form masuk dengan email dan kata sandi. Hanya akun aktif yang bisa masuk, dan setelah login pengguna diarahkan ke dashboard sesuai perannya._

### Dosen dan Tenaga Pendidik

**Dashboard Dosen: progres belum lengkap**

<p align="center"><img src="docs/screenshots/04-dashboard-dosen-progres.png" alt="Dashboard Dosen: progres belum lengkap" width="90%"></p>

_Menampilkan persentase progres menuju jabatan berikutnya (contoh 60%), rincian capaian dan target tiap syarat, serta syarat apa saja yang masih kurang._

**Dashboard Dosen: seluruh syarat terpenuhi**

<p align="center"><img src="docs/screenshots/05-dashboard-dosen-layak.png" alt="Dashboard Dosen: seluruh syarat terpenuhi" width="90%"></p>

_Saat progres mencapai 100%, sistem menandai dosen layak naik jabatan dan tombol **Ajukan sekarang** muncul._

**Kinerja Saya**

<p align="center"><img src="docs/screenshots/06-kinerja.png" alt="Kinerja Saya" width="90%"></p>

_Daftar kegiatan yang dicatat dosen (tambah, ubah, hapus). Setiap catatan membawa angka kredit pada satu syarat dan langsung memperbarui progres serta notifikasi._

**Dokumen Pendukung**

<p align="center"><img src="docs/screenshots/07-dokumen.png" alt="Dokumen Pendukung" width="90%"></p>

_Unggah bukti kegiatan (PDF, gambar, atau Word, maksimal 5 MB), kelompokkan per jenis dokumen, dan kaitkan ke kegiatan kinerja bila perlu._

**Pengajuan Kenaikan Jabatan**

<p align="center"><img src="docs/screenshots/08-pengajuan-dosen.png" alt="Pengajuan Kenaikan Jabatan" width="90%"></p>

_Dosen mengirim pengajuan setelah semua syarat terpenuhi, memantau statusnya (menunggu, disetujui, atau ditolak), dan bisa membatalkannya selama belum diputuskan._

**Notifikasi**

<p align="center"><img src="docs/screenshots/09-notifikasi.png" alt="Notifikasi" width="90%"></p>

_Pemberitahuan otomatis, contohnya *"Anda telah menyelesaikan 60% persyaratan"*, informasi sudah memenuhi syarat, dan keputusan pimpinan. Bisa ditandai dibaca atau dihapus._

### Admin

**Dashboard Admin**

<p align="center"><img src="docs/screenshots/10-dashboard-admin.png" alt="Dashboard Admin" width="90%"></p>

_Ringkasan jumlah akun, dosen, jenjang jabatan, dan syarat, ditambah pengajuan terbaru serta pintasan untuk menambah data._

**Kelola Akun dan Karyawan**

<p align="center"><img src="docs/screenshots/11-akun-karyawan.png" alt="Kelola Akun dan Karyawan" width="90%"></p>

_Daftar akun dengan pencarian (nama, email, NIP) dan filter peran. Admin dapat menambah, mengubah, menonaktifkan, atau menghapus akun beserta jabatannya._

**Kelola Syarat Kenaikan Jabatan**

<p align="center"><img src="docs/screenshots/12-syarat-kenaikan.png" alt="Kelola Syarat Kenaikan Jabatan" width="90%"></p>

_Admin menyiapkan syarat tiap jenjang tujuan: kategori, nama syarat, dan target angka kredit. Data inilah yang dipakai sistem untuk menghitung progres._

### Pimpinan

**Dashboard Pimpinan**

<p align="center"><img src="docs/screenshots/13-dashboard-pimpinan.png" alt="Dashboard Pimpinan" width="90%"></p>

_Pimpinan memantau progres seluruh dosen dalam satu tabel, lengkap dengan status layak atau belum layak dan jumlah pengajuan yang menunggu._

**Verifikasi Pengajuan**

<p align="center"><img src="docs/screenshots/14-verifikasi-pengajuan.png" alt="Verifikasi Pengajuan" width="90%"></p>

_Detail pengajuan berisi data dosen, kinerja, dan dokumen pendukung yang bisa diunduh. Pimpinan menyetujui atau menolak (catatan wajib saat menolak), lalu dosen menerima notifikasi._

## Peran pengguna dan akun demo

| Peran | Pengguna | Yang dilakukan di sistem |
|---|---|---|
| **Admin** | Staf program studi | Mengelola akun/karyawan, jabatan, syarat kenaikan; memantau dan menghapus pengajuan |
| **Dosen** | Dosen dan tenaga pendidik | Mencatat kinerja, mengunggah dokumen, melihat progres dan notifikasi, mengajukan kenaikan jabatan |
| **Pimpinan** | Ketua prodi / verifikator | Memantau progres seluruh dosen, memeriksa dan memutuskan pengajuan |
| **Guest** | Pengunjung umum (tanpa login) | Melihat beranda dan informasi persyaratan kenaikan jabatan |

Akun demo dibuat oleh seeder (kata sandi semuanya `password`):

| Email | Peran | Keterangan |
|---|---|---|
| `admin@pilkom.test` | Admin | |
| `pimpinan@pilkom.test` | Pimpinan | Ketua prodi |
| `budi@pilkom.test` | Dosen | Asisten Ahli, progres menuju Lektor **60%** |
| `sari@pilkom.test` | Dosen | Asisten Ahli, progres **100%** (sudah bisa mengajukan) |

## Teknologi

- PHP 8.3 atau lebih baru
- Laravel 13
- Blade + CSS biasa (tanpa langkah build front-end)
- MySQL/MariaDB (atau SQLite)
- Composer

## Instalasi

```bash
# 1. Salin repositori
git clone <url-repositori> sistem-karyawan
cd sistem-karyawan

# 2. Pasang dependensi
composer install

# 3. Siapkan environment
cp .env.example .env
php artisan key:generate
```

Edit `.env`. Untuk **MySQL** (buat dulu database kosong `sistem_karyawan`):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sistem_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

```bash
php artisan migrate --seed
php artisan serve
```

Buka <http://127.0.0.1:8000>. Untuk mengulang dari awal: `php artisan migrate:fresh --seed`.

## Alur kerja dan cara hitung progres

1. Admin membuat **jenjang jabatan** (mis. Asisten Ahli, Lektor, Lektor Kepala, Guru Besar) dengan nomor **urutan**.
2. Admin membuat **syarat** untuk tiap jenjang tujuan. Setiap syarat punya kategori
   (Pendidikan, Penelitian, Pengabdian, Penunjang) dan **target angka kredit**.
3. Dosen mencatat **kinerja**. Tiap catatan dikaitkan ke satu syarat dan membawa angka kredit.
4. Sistem menentukan **jabatan tujuan** dosen, yaitu jenjang dengan urutan terkecil di atas jabatannya sekarang.
5. **Progres** dihitung dari syarat jabatan tujuan:

   ```
   capaian syarat  = jumlah angka kredit kinerja pada syarat itu
   terhitung       = min(capaian syarat, target syarat)      # kelebihan tidak dihitung
   persen progres  = jumlah terhitung / jumlah target semua syarat × 100
   layak           = setiap syarat sudah mencapai targetnya
   ```

   Contoh: target Pendidikan 50, Penelitian 30, Pengabdian 10, Penunjang 10 (total 100).
   Capaian 40 dan 20 pada dua syarat pertama berarti progres **60%**.
6. Setiap kinerja berubah, sistem memperbarui **notifikasi**: pesan progres (beserta syarat yang masih kurang)
   atau pesan "memenuhi syarat" bila sudah layak.
7. Saat layak, dosen menekan **Ajukan**. Pimpinan menerima notifikasi, memeriksa kinerja dan dokumen,
   lalu **menyetujui** (jabatan dosen otomatis naik dan progres dihitung ulang ke jenjang berikutnya) atau
   **menolak** (catatan wajib diisi).

## Dokumentasi fungsi

Semua rute ada di `routes/web.php`. Kolom *Rute* memakai nama rute Laravel.

### 1. Autentikasi (`AuthController`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `form()` | `login` (GET `/login`) | Menampilkan form login. Hanya untuk yang belum login. |
| `login()` | `login.proses` (POST `/login`) | Memvalidasi email dan sandi, hanya menerima akun **aktif**, membuat ulang sesi, lalu mengarahkan ke dashboard. |
| `logout()` | `logout` (POST `/logout`) | Mengakhiri sesi, membatalkan token CSRF lama, kembali ke beranda. |

### 2. Halaman publik / Guest (`HomeController`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `beranda()` | `beranda` (GET `/`) | Ringkasan sistem: jumlah jenjang, syarat, dosen aktif, daftar jabatan, dan alur kenaikan jabatan. |
| `informasi()` | `informasi` (GET `/informasi`) | Daftar persyaratan angka kredit per jenjang beserta total. |

### 3. Dashboard (`DashboardController`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `index()` | `dashboard` (GET `/dashboard`) | Mengarahkan pengguna ke dashboard sesuai perannya. |
| `admin()` | `admin.dashboard` | Statistik akun, dosen, jabatan, syarat, dan pengajuan terbaru. |
| `dosen()` | `dosen.dashboard` | Persentase progres, rincian per syarat, status kelayakan, dan pengajuan terakhir. |
| `pimpinan()` | `pimpinan.dashboard` | Tabel progres seluruh dosen aktif dan jumlah pengajuan menunggu. |

### 4. Profil (`ProfilController`) dan Notifikasi (`NotifikasiController`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `ProfilController@edit()` | `profil.edit` | Menampilkan data kepegawaian dan form ubah akun. |
| `ProfilController@update()` | `profil.update` | Mengubah nama, email, dan (opsional) kata sandi sendiri. |
| `NotifikasiController@index()` | `notifikasi.index` | Daftar notifikasi milik pengguna, 10 per halaman. |
| `NotifikasiController@baca()` | `notifikasi.baca` | Menandai satu notifikasi sudah dibaca (hanya milik sendiri). |
| `NotifikasiController@bacaSemua()` | `notifikasi.baca-semua` | Menandai semua notifikasi sudah dibaca. |
| `NotifikasiController@destroy()` | `notifikasi.destroy` | Menghapus satu notifikasi (hanya milik sendiri). |

### 5. Admin (awalan `/admin`)

**Akun & karyawan** (`Admin\UserController`, resource `admin.users.*`)

| Fungsi | Penjelasan |
|---|---|
| `index()` | Daftar akun dengan pencarian (nama, email, NIP) dan filter peran. |
| `create()` / `store()` | Form dan penyimpanan akun baru, termasuk jabatan. Email dan NIP harus unik, kata sandi minimal 8 karakter. |
| `edit()` / `update()` | Mengubah data akun. Kata sandi kosong berarti tidak diganti. Admin tidak bisa menonaktifkan atau menurunkan peran dirinya sendiri. |
| `destroy()` | Menghapus akun beserta kinerja dan dokumennya. Akun sendiri tidak bisa dihapus. |

**Jabatan** (`Admin\JabatanController`, resource `admin.jabatan.*`)

| Fungsi | Penjelasan |
|---|---|
| `index()` | Daftar jenjang beserta jumlah syarat dan jumlah pemegang jabatan. |
| `create()` / `store()` | Menambah jabatan. Nomor urutan harus unik. |
| `edit()` / `update()` | Mengubah nama, urutan, keterangan. |
| `destroy()` | Menghapus jabatan dan syaratnya. Ditolak bila masih ada karyawan yang memegang jabatan tersebut. |

**Syarat kenaikan** (`Admin\SyaratController`, resource `admin.syarat.*`)

| Fungsi | Penjelasan |
|---|---|
| `index()` | Daftar syarat dengan filter jabatan tujuan. |
| `create()` / `store()` | Menambah syarat: jabatan tujuan, kategori, nama, target angka kredit. |
| `edit()` / `update()` | Mengubah syarat. |
| `destroy()` | Menghapus syarat (kinerja yang terkait ikut terhapus). |

**Pengajuan** (`Admin\PengajuanController`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `index()` | `admin.pengajuan.index` | Seluruh pengajuan dengan filter status. |
| `destroy()` | `admin.pengajuan.destroy` | Menghapus data pengajuan yang keliru. |

### 6. Dosen (awalan `/dosen`)

**Kinerja** (`Dosen\KinerjaController`, resource `dosen.kinerja.*`)

| Fungsi | Penjelasan |
|---|---|
| `index()` | Daftar kinerja milik dosen, terbaru lebih dulu. |
| `create()` / `store()` | Mencatat kegiatan. Pilihan syarat dibatasi ke syarat jabatan tujuan; tanggal tidak boleh di masa depan. Setelah tersimpan, notifikasi progres diperbarui. |
| `edit()` / `update()` | Mengubah catatan milik sendiri, lalu memperbarui notifikasi. |
| `destroy()` | Menghapus catatan milik sendiri, lalu memperbarui notifikasi. |

**Dokumen** (`Dosen\DokumenController`, resource `dosen.dokumen.*`)

| Fungsi | Penjelasan |
|---|---|
| `index()` | Daftar dokumen milik dosen. |
| `create()` / `store()` | Mengunggah berkas (pdf, jpg, jpeg, png, doc, docx; maks 5 MB), opsional dikaitkan ke satu kinerja. |
| `edit()` / `update()` | Mengubah nama, jenis, kaitan kinerja; berkas diganti hanya bila memilih berkas baru (berkas lama dihapus). |
| `destroy()` | Menghapus data dan berkas fisik. |
| `unduh()` | Rute `dokumen.unduh`. Mengunduh berkas. Hanya pemilik, admin, atau pimpinan. |

**Pengajuan** (`Dosen\PengajuanController`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `index()` | `dosen.pengajuan.index` | Status kelayakan, tombol ajukan, dan riwayat pengajuan. |
| `store()` | `dosen.pengajuan.store` | Mengirim pengajuan. Ditolak bila belum layak atau masih ada pengajuan menunggu. Seluruh pimpinan aktif dinotifikasi. |
| `destroy()` | `dosen.pengajuan.destroy` | Membatalkan pengajuan selama masih berstatus menunggu. |

### 7. Pimpinan (`Pimpinan\PengajuanController`, awalan `/pimpinan`)

| Fungsi | Rute | Penjelasan |
|---|---|---|
| `index()` | `pimpinan.pengajuan.index` | Daftar pengajuan dengan filter status. |
| `show()` | `pimpinan.pengajuan.show` | Detail: data dosen, kinerja untuk jabatan tujuan, dokumen pendukung, dan form keputusan. |
| `putusan()` | `pimpinan.pengajuan.putusan` | Menyetujui atau menolak (catatan wajib saat menolak). Dilakukan dalam satu transaksi database. Bila disetujui, jabatan dosen diperbarui dan progres dihitung ulang ke jenjang berikutnya. Dosen menerima notifikasi keputusan. |

### 8. Logika inti

| Komponen | Penjelasan |
|---|---|
| `Services\ProgresService::jabatanTujuan()` | Jenjang dengan urutan terkecil di atas jabatan dosen saat ini. |
| `Services\ProgresService::hitung()` | Menghitung progres, rincian tiap syarat, dan status layak (rumus di bagian [Alur kerja](#alur-kerja-dan-cara-hitung-progres)). |
| `Services\ProgresService::perbaruiNotifikasi()` | Membuat atau memperbarui notifikasi `progres` atau `layak`; notifikasi `layak` hanya dibuat sekali selama masih layak. |
| `Http\Middleware\CekPeran` | Middleware pembatas peran, dipakai di rute sebagai `CekPeran::class.':admin'`. Peran tidak sesuai mendapat HTTP 403. |

### Ringkasan jumlah fungsi pengelolaan data

Lima jenis data memiliki tambah, lihat, ubah, hapus penuh (akun/karyawan, jabatan, syarat, kinerja, dokumen) = **20 fungsi**.
Ditambah pengajuan (ajukan, lihat, batalkan/hapus, putuskan) dan notifikasi (lihat, baca, hapus), totalnya lebih dari 25 fungsi.