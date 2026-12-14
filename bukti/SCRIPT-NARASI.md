# Naskah Narasi Video Demo C1–C4

File video: `bukti/video-demo-c1-c4.mp4` (durasi 4 menit 43 detik, 1022×620, tanpa suara).

Video ini **belum ada narasi suara**. Rekam suara kamu sendiri sambil memutar video, pakai naskah di bawah. Kalau pembimbing minta narasi langsung, ikuti urutan yang sama.

## Menit penting (isi kolom "Menit di video" di formulir)

| Menit | Isi |
|---|---|
| 0:00 | Pembuka: nama karya dan masalah yang diselesaikan |
| 0:09 | Login memakai akun contoh (password tersamar) |
| 0:35 | Dashboard: daftar pengaduan milik pelapor |
| 0:57 | Cari "Perpustakaan": tabel berubah tanpa reload |
| 1:09 | Ketik "zzz": state loading, data kosong |
| 1:42 | Hapus pencarian: data muncul lagi |
| 2:14 | Klik "Tes Error": state galat, server balas 500, tombol "Coba Lagi" |
| 2:20 | Klik "Coba Lagi": data kembali |
| 2:48 | Buka form "Ajukan Pengaduan" |
| 2:55 | Kirim form kosong: 4 pesan error merah, tidak ada data terkirim |
| 3:20 | Isi lokasi dan kategori: pesan error hilang satu per satu |
| 3:40 | Pilih foto: pratinjau foto muncul tanpa reload |
| 4:10 | Kode `showError()`/`clearError()` dan alasan memakai inline style |
| 4:22 | Kode `fetchPengaduan()` dan state loading, error, empty |

## Kalimat "Satu keputusan teknis" (wajib diucapkan, 2–4 kalimat)

Ucapkan salah satu saat bagian kode tampil di layar (4:10–4:43).

- **Interaksi (C1):** "Interaksi: saya menaruh pratinjau foto di listener `change`, dan hasil `FileReader` langsung ditulis ke `src` gambar. Saya pilih cara ini karena foto bisa dilihat sebelum diunggah. Keadaan ada foto atau belum saya simpan sebagai class `hidden` di DOM, jadi tampilan selalu sama dengan keadaan sebenarnya. Saya pastikan dengan memilih foto: gambar muncul dan alamat halaman tidak berubah."
- **Validasi (C2):** "Validasi: `validateForm()` berjalan di listener `submit` dan memanggil `e.preventDefault()` saat ada isian salah, jadi tidak ada request ke server. Saya pakai inline style untuk border merah karena class Tailwind abu-abu menang atas class merah. Pemeriksaan di browser hanya untuk umpan balik cepat; server tetap memeriksa ulang, karena JavaScript bisa dimatikan. Saya pastikan lewat tab Network: form kosong tidak menghasilkan request."
- **Data (C3):** "Data: saya memanggil `fetchPengaduan()` dari listener `input` dengan debounce 300 milidetik, supaya satu ketikan tidak menjadi satu permintaan. Data diambil ulang setiap filter berubah, bukan disimpan di cache, karena status bisa berubah kapan saja. Hasil JSON dipetakan ke baris tabel lewat `innerHTML`. Saya pastikan di tab Network: setiap pencarian muncul satu permintaan 200, dan tabel ikut berubah."
- **Keadaan (C4):** "Keadaan: ketiga keadaan ditangani di satu fungsi. Loading tampil lebih dulu, lalu data kosong, galat, atau tabel, dan ketiganya disembunyikan di awal permintaan supaya tidak tampil bersamaan. Galat saya uji dengan tombol Tes Error yang meminta server membalas 500, jadi tidak perlu mematikan jaringan. Saya pastikan dengan mengetik zzz, klik Tes Error, lalu Coba Lagi."

## Naskah

**0:00 — Pembuka**
"Saya membuat Sistem Pengaduan Sarana Sekolah, aplikasi berbasis Laravel untuk SMK Negeri 5 Surakarta. Masalahnya, laporan kerusakan sarana masih disampaikan lewat lisan atau catatan, jadi status perbaikan sulit dilacak. Aplikasi ini mencatat pengaduan, menampilkan riwayatnya, dan memberi tahu kalau data gagal dimuat."

**0:09 — Login**
"Saya masuk memakai akun contoh milik pelapor. Halaman login punya validasi sendiri, dan password tidak saya tampilkan."

**0:35 — Dashboard**
"Setelah masuk, pelapor melihat ringkasan status dan riwayat pengaduannya. Data ini diambil dari server setelah halaman terbuka."

**0:57 — Pencarian**
"Saya ketik Perpustakaan. JavaScript menunggu 300 milidetik setelah ketikan terakhir, lalu memanggil endpoint pencarian dengan fetch. Hasilnya langsung mengganti isi tabel tanpa memuat ulang halaman."

**1:09 — Data kosong**
"Kalau saya ketik kata yang tidak ada, aplikasi menampilkan keadaan sedang memuat, lalu keadaan data kosong. Pengguna tidak dibiarkan menebak apakah aplikasi rusak atau memang tidak ada hasil."

**2:14 — Server galat**
"Tombol Tes Error memaksa server membalas status 500. Aplikasi menangkap kegagalan itu dengan blok catch, menyembunyikan tabel, dan menampilkan pesan gagal beserta tombol Coba Lagi. Saya klik Coba Lagi, dan data muncul kembali."

**2:48 — Form pengaduan**
"Ini form pengaduan. Saya sengaja mengirim form kosong dulu. Validasi berjalan di browser sebelum ada request ke server: lokasi, kategori, deskripsi, dan foto masing-masing memberi pesan error, dan halaman tidak berpindah."

**3:20 — Perbaiki isian**
"Begitu tiap kolom saya isi, pesan errornya hilang sendiri, karena tiap field punya listener yang memanggil fungsi pembersih error. Jadi pengguna tidak perlu menunggu sampai menekan kirim lagi."

**3:40 — Pratinjau foto**
"Setelah foto dipilih, event change memicu FileReader. Hasilnya dipakai sebagai sumber gambar pratinjau, ikon placeholder disembunyikan, dan ukuran file ditulis di bawahnya. Halaman tetap tidak dimuat ulang."

**4:10 — Kode bagian kunci**
"Ini fungsi showError dan clearError. Saya memakai inline style untuk border dan latar merah, bukan class Tailwind, karena urutan CSS Tailwind membuat class border abu-abu menang atas border merah. Dengan inline style, warna error selalu menang."

**4:22 — Kode pengambilan data**
"Dan ini fungsi fetchPengaduan. Setiap kali dipanggil, ia menampilkan state loading lebih dulu, memeriksa response.ok, lalu memilih satu dari tiga keadaan: tabel berisi data, data kosong, atau pesan error. Semua keadaan ditangani di satu tempat, jadi tampilan tidak pernah kosong tanpa penjelasan."

**Penutup**
"Kode lengkap ada di repositori GitHub Sistem-Pelaporan, dan bukti tertulis ada di BUKTI-C1-C4.md."

## Catatan sebelum dikumpulkan

0. Rekam tambahan 30–45 detik dengan panel DevTools terbuka, karena perekam browser tidak ikut merekam DevTools: F12 → tab **Network** → klik **KIRIM PENGADUAN** saat form kosong (tidak ada request) → isi form dengan benar → klik kirim (muncul request `POST`). Sambungkan klip ini di akhir video, lalu sebut menitnya untuk C2 dan C3.
1. Unggah video ke YouTube sebagai **Unlisted**, atau ke Google Drive dengan akses **siapa saja yang punya tautan**. File `.mp4` ini bisa langsung diunggah.
2. Tempel tautannya di formulir, dan isi kolom menit sesuai tabel di atas.
3. Tidak ada kata sandi, token, atau kunci yang tampil di video. Password diketik dan tersamar. Data di layar hanya lokasi, kategori, tanggal, dan status; tidak ada nama orang lain, alamat, atau nomor layanan.
4. Ini rekaman layar asli aplikasi yang berjalan di `127.0.0.1:8000`, bukan video buatan AI.
