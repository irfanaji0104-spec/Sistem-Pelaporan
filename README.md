# SPSS - Sistem Pengaduan Sarana Sekolah

Aplikasi web manajemen pengaduan fasilitas sekolah berbasis Laravel — memfasilitasi siswa untuk melaporkan kerusakan sarana lengkap dengan bukti foto, memantau status tindak lanjut secara real-time, serta membantu petugas dan admin mengelola rekapitulasi perbaikan.

## Masalah

Sebelum ada aplikasi ini, laporan kerusakan sarana sekolah dilakukan secara manual (lisan, WhatsApp, atau kertas). Akibatnya:

- Laporan sulit dilacak dan sering hilang.
- Tidak ada status tindak lanjut yang jelas (menunggu / sedang diproses / selesai).
- Tidak ada bukti foto yang menyertai laporan.
- Admin sulit mengelola dan merekapitulasi laporan secara efisien.
- Tidak ada cara bagi siswa atau guru untuk melihat status pengaduan mereka secara mandiri.

## Fitur

### 1. Autentikasi berbasis peran
- Halaman login dengan input email / NIS / NIP.
- Peran: Admin, Guru, Siswa, Petugas.
- Setelah login, pengguna diarahkan ke dashboard sesuai peran masing-masing.

### 2. Dashboard Admin
- Menampilkan ringkasan pengaduan: Total, Pending, Approved/Diproses, Selesai.
- Daftar pengaduan pending terbaru.
- Grafik pengaduan per bulan.

### 3. Data Master (hanya Admin)
- Kelola data pengguna (tambah, edit, nonaktifkan).
- Kelola kategori kerusakan.
- Kelola lokasi/ruangan.

### 4. Dashboard Pelapor (Siswa / Guru / Petugas)
- Menampilkan status pengaduan sendiri: Pending, Sedang Diproses, Selesai.
- Riwayat pengaduan dengan fitur pencarian dan filter tanpa memuat ulang halaman (client-side + server-side search).
- Tombol ajukan pengaduan baru.

### 5. Form pengaduan
- Pilih lokasi/ruangan.
- Pilih kategori kerusakan.
- Deskripsi kerusakan.
- Upload foto bukti (JPG/PNG, maks 2MB).
- Status awal otomatis: Pending.

### 6. Verifikasi Pengaduan (hanya Admin)
- Admin dapat melihat dan memverifikasi pengaduan.
- Status dapat diubah: Approved / Diproses / Selesai / Ditolak.

### 7. Pencarian dan filter
- Pencarian sisi klien (client-side) untuk preview.
- Pencarian sisi server (server-side) dengan debounce 300 ms.
- Filter berdasarkan status.

### 8. Penanganan error
- Menampilkan pesan "Gagal Memuat Data" jika server bermasalah.
- Tombol "Coba Lagi" untuk retry.
- Halaman kosong yang ramah pengguna jika data tidak ada.

## Tech Stack
- PHP 8.2 & Laravel 12 (Backend & Validasi)
- Blade Template & Tailwind CSS (Frontend Responsif)
- MySQL / TiDB Cloud (Database)
- Render (Cloud Hosting)

## Screenshot

![Dashboard Pelapor SPSS](./dashboard%20pelapor.png)
![Form Pengaduan SPSS](./form%20pengaduan.png)

## Cara Menjalankan

1. Clone repository ini ke komputer lokal:
   ```bash
   git clone [https://github.com/irfanaji0104-spec/Sistem-Pelaporan.git](https://github.com/irfanaji0104-spec/Sistem-Pelaporan.git)
   cd Sistem-Pelaporan

## Deploy Otomatis (Render)

Repo ini sudah berisi `render.yaml` + `Dockerfile`. Setiap `git push` ke branch `main` otomatis membangun ulang dan men-deploy ulang aplikasi.

Langkah sekali saja:
1. Buka https://dashboard.render.com/blueprints lalu pilih **New Blueprint Instance**.
2. Pilih repo GitHub `irfanaji0104-spec/Sistem-Pelaporan`, branch `main`.
3. Klik **Apply**. Render akan membuat web service `spss-pengaduan` (plan Free, region Singapore).

Data bawaan:
- Default memakai SQLite (isi data kembali ke awal setiap deploy/restart).
- Untuk data permanen, tambahkan environment variable di Render: `DB_CONNECTION=mysql`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (mis. TiDB Cloud), lalu impor `spss_db.sql` ke database itu dan ubah `SEED_DATABASE` menjadi `false`.

Akun demo (dari seeder, password `password`): `bu.ratna@smkn5ska.sch.id` (admin), `siti.a@smkn5ska.sch.id` (siswa), `sari@smkn5ska.sch.id` (guru).

### Alternatif tanpa kartu: EthioDeploy

EthioDeploy gratis, tidak minta kartu, dan otomatis deploy ulang tiap push ke `main`. Dockerfile di repo ini langsung dipakai.
1. Buka https://ethiodeploy.com/login, masuk dengan GitHub, lalu izinkan akses ke repo `Sistem-Pelaporan`.
2. Klik **New Project**, pilih repo tersebut dan branch `main`. Biarkan Builder di **Auto** (Dockerfile terdeteksi).
3. Opsional: di **Settings → Environment** isi `APP_URL=https://<nama-proyek>.ethiodeploy.app`.
4. Klik **Deploy**. Situs aktif di `https://<nama-proyek>.ethiodeploy.app`.

Catatan: plan Free tidur setelah 30 menit tanpa pengunjung (pengunjung berikutnya menunggu beberapa detik), RAM 256 MB, dan data SQLite hilang tiap deploy. Untuk data permanen, tambahkan addon MySQL (gratis 512 MB) lalu isi env `DB_CONNECTION=mysql` dan `DB_URL=<connection URL dari addon>`.

## Batasan

### Yang sudah diuji
- Deploy otomatis dari GitHub ke EthioDeploy berhasil, situs live di https://sistem-pelaporan.ethiodeploy.app.
- Halaman login tampil. Login admin lewat curl berhasil masuk ke dashboard admin.
- Addon MySQL terpasang. Tabel-tabel aplikasi (users, pengaduan, kategori_kerusakan, dll.) sudah dibuat.

### Yang belum diuji
- Fitur lewat browser belum dicoba satu per satu: buat/edit pengaduan, upload bukti, laporan/rekap, ekspor, dan ganti password.
- Data tetap setelah deploy ulang belum dibuktikan dengan deploy kedua. Kode sudah diatur agar password dan pengaduan tidak di-reset.
- Tampilan hanya dicek di halaman login. Halaman lain belum dicek visual.
- Belum diuji di iPhone. Pengujian baru di Chrome dan Android.
- Muat pertama setelah aplikasi tidur (30 menit tidak dipakai) belum diukur.
- Rekap dibatasi paling banyak 500 karyawan.

### Catatan internet
- Semua fitur butuh internet. Aplikasi ini berbentuk web dan tidak bisa dipakai tanpa internet.