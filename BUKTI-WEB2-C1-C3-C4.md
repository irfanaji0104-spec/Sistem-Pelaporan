# Bukti Kompetensi WEB-02 (C1, C3, C4) — Sistem Pengaduan Sarana Sekolah

Repo: `https://github.com/irfanaji0104-spec/Sistem-Pelaporan` (branch `main`, folder kode: `spss/`).
Halaman bukti: form **Ajukan Pengaduan** (`/pelapor/pengaduan/create`), dashboard pelapor, dan layout.

---

## 0. Lokasi bukti per kemampuan

| Kemampuan | Berkas dan baris | Video (menit) | Gambar |
|---|---|---|---|
| C1 — struktur halaman semantik | `resources/views/layouts/pelapor.blade.php` L19–L31; `resources/views/pelapor/pengaduan/create.blade.php` L8–L15, L129–L151 | 0:00–0:03 (video utama) | `bukti/web2-c4-valid.png` |
| C3 — tata letak menyesuaikan ukuran layar | `resources/views/pelapor/pengaduan/create.blade.php` L19–L21, L117, L129; `layouts/pelapor.blade.php` L20, L29; `layouts/admin.blade.php` L23–L26, L113 | 0:00–0:18 sempit, 0:18–0:26 lebar (video C3) | `bukti/web2-c3-mobile.png` |
| C4 — formulir berlabel, jenis input, pesan validasi | `create.blade.php` L31–L34, L50–L53, L69–L72, L82–L97; pesan L45, L64, L77, L112; logika L172–L203, L205–L268, L296–L303 | 0:03–0:45 (video utama) | `bukti/web2-c4-validasi.png`, `bukti/web2-c4-valid.png` |

Video:

| File | Durasi | Isi | Unduh |
|---|---|---|---|
| `bukti/web2-demo.webm` | 1:02 | Form kosong dikirim → 4 pesan error; deskripsi "rusak" → error minimal 10 karakter; isian diperbaiki → pesan hilang; foto dipilih → pratinjau muncul; layar dikecilkan lalu dibesarkan lagi | [unduh](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/web2-demo.webm) |
| `bukti/web2-c3-responsif.webm` | 0:26 | Halaman dalam ukuran 390×844 (satu kolom, menu samping pindah ke bawah), lalu 1280×720 (dua kolom dengan panel info di kanan) | [unduh](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/web2-c3-responsif.webm) |

Halaman GitHub tidak memutar video langsung. Klik tautan **unduh**, lalu buka dengan Chrome, Edge, atau VLC.

---

## C1 — Struktur halaman semantik

**Berkas dan baris:**

| Bagian | Berkas | Baris | Link |
|---|---|---|---|
| `header` + `h1` judul aplikasi | `layouts/pelapor.blade.php` | L19–L31 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/layouts/pelapor.blade.php#L19-L31) |
| `main` sebagai wadah konten | `layouts/pelapor.blade.php` | L28–L31 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/layouts/pelapor.blade.php#L28-L31) |
| `nav` breadcrumb + `h2` judul halaman | `pelapor/pengaduan/create.blade.php` | L8–L15 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L8-L15) |
| `aside` + `h3` panel info, `ul`/`li` daftar tips | `pelapor/pengaduan/create.blade.php` | L129–L151 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L129-L151) |

**Urutan heading:** `h1` "Sistem Pengaduan Sarana Sekolah - Dashboard Pelapor" (layout) → `h2` "Form Pengaduan Kerusakan Sarana" (halaman) → `h3` "Info Pengaduan" (panel samping). Tidak ada lompatan tingkat.

**Satu keputusan teknis:** Struktur: saya memakai `header` untuk kepala halaman, `main` untuk isi, `aside` untuk panel info di samping, dan `nav` untuk breadcrumb, bukan `div` biasa, supaya pembaca layar dan mesin pencari tahu peran tiap bagian. Panel "Info Pengaduan" saya jadikan `aside` karena isinya pelengkap, bukan bagian dari alur pengisian form. Daftar tips saya tulis sebagai `ul`/`li` karena isinya memang daftar, sehingga tiap butir terbaca sebagai satu item. Cara memastikan: struktur ini muncul di panel Accessibility DevTools sebagai `banner`, `main`, `complementary`, dan `navigation` (tampak pada pohon aksesibilitas halaman ini).

---

## C3 — Tata letak menyesuaikan ukuran layar

**Berkas dan baris:**

| Aturan | Berkas | Baris | Link |
|---|---|---|---|
| Grid form: 1 kolom di HP, 3 kolom di layar lebar | `pelapor/pengaduan/create.blade.php` | L19–L21 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L19-L21) |
| Tombol aksi menumpuk di HP, sejajar di layar lebar | `pelapor/pengaduan/create.blade.php` | L117 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L117) |
| Panel info jadi 1 dari 3 kolom hanya di layar lebar | `pelapor/pengaduan/create.blade.php` | L129 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L129) |
| Padding header dan `main` bertambah di layar lebar | `layouts/pelapor.blade.php` | L20, L29 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/layouts/pelapor.blade.php#L20) |
| Sidebar admin tersembunyi di HP, tetap tampil di layar lebar | `layouts/admin.blade.php` | L23–L26, L113 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/layouts/admin.blade.php#L23-L26) |

Aturan tata letak ada di utility Tailwind pada berkas Blade di atas, dengan sumber gaya `resources/css/app.css` L1 (`@import "tailwindcss"`).

**Satu keputusan teknis:** Tata letak: saya memakai grid Tailwind `grid-cols-1 lg:grid-cols-3` pada form, jadi di layar sempit semua isian menumpuk satu kolom dan panel info turun ke bawah, sedangkan di layar lebar panel itu mengisi kolom kanan. Saya pilih titik ubah `lg` (1024px), bukan `sm`, karena form punya dua kolom isian dan panel samping yang baru muat setelah layar cukup lebar. Tombol aksi memakai `flex-col sm:flex-row` supaya tetap mudah ditekan dengan jari di HP. Cara memastikan: saya merekam halaman pada 390×844 lalu 1280×720 (lihat `bukti/web2-c3-responsif.webm`); tidak ada teks terpotong, dan tombol tetap terlihat penuh.

---

## C4 — Formulir dengan label, jenis input, dan pesan validasi

**Berkas dan baris:**

| Bagian | Baris | Link |
|---|---|---|
| `label for="lokasi_id"` + `select` (pilihan ruangan) | L31–L34 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L31-L34) |
| `label for="kategori_id"` + `select` (pilihan kategori) | L50–L53 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L50-L53) |
| `label for="deskripsi"` + `textarea` | L69–L72 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L69-L72) |
| `label for="foto_bukti"` + `input type="file" accept="image/*" capture="environment"` | L82–L97 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L82-L97) |
| Pesan validasi `role="alert"` untuk tiap field | L45, L64, L77, L112 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L45) |
| `showError()` / `clearError()` (isi pesan, `aria-invalid`) | L172–L203 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L172-L203) |
| `validateFoto()` / `validateForm()` (aturan validasi) | L205–L268 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L205-L268) |
| Guard `submit`: tahan kirim bila tidak valid | L296–L303 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L296-L303) |
| Form login: `label` + `input type="password"` + pesan error | `auth/login.blade.php` L34–L46, L54–L74 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/auth/login.blade.php#L34-L46) |

**Satu keputusan teknis:** Formulir: saya memakai `select` untuk lokasi dan kategori, bukan kotak teks bebas, karena pilihannya berasal dari data master sekolah sehingga nilai yang masuk selalu cocok dengan tabel lokasi dan kategori. Untuk foto saya memakai `input type="file"` dengan `accept="image/*"` dan `capture="environment"`, supaya di HP langsung membuka kamera belakang dan hanya berkas gambar yang bisa dipilih. Pesan validasi saya tulis di elemen `<p role="alert">` yang dihubungkan ke field lewat `aria-describedby`, dan `aria-invalid` diisi otomatis saat error, jadi pesan terbaca pembaca layar dan bukan hanya warna merah. Cara memastikan: kirim form kosong, muncul empat pesan; isi deskripsi "rusak", pesan berubah menjadi "minimal 10 karakter"; perbaiki isian, pesan hilang sendiri.

Gambar bukti:

![4 pesan validasi form pengaduan](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/web2-c4-validasi.png)

![Form setelah isian benar, tanpa pesan error](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/web2-c4-valid.png)

![Halaman pada lebar 390 piksel](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/web2-c3-mobile.png)

---

## Riwayat commit terkait

```
feat: perjelas label, atribut aksesibilitas, dan pesan validasi form pengaduan
9b70c3d feat: tambah validasi client-side dan pesan error pada form ajukan pengaduan
cb905e0 feat: tambah pencarian asinkron fetch API dan state loading/empty/error
```
