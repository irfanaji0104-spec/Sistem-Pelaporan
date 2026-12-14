# Bukti Kompetensi C1–C4 — Sistem Pengaduan Sarana Sekolah

Repo: `https://github.com/irfanaji0104-spec/Sistem-Pelaporan` (branch `main`, folder kode: `spss/`).
Server uji: `php artisan serve` di `http://127.0.0.1:8000`, login `siti.a@smkn5ska.sch.id` (siswa).

---

## 1. Kode sumber interaksi dan alur dari aksi pengguna sampai tampilan berubah

### C1 — DOM berubah karena listener (preview foto, tanpa reload)

File: `resources/views/pelapor/pengaduan/create.blade.php`

| Bagian | Baris | Link |
|---|---|---|
| Elemen yang berubah (`img#foto-preview`, `svg#foto-placeholder`, `p#file-name`) | L85–L108 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L85-L108) |
| Listener `input.addEventListener('change', ...)` + `FileReader` | L269–L288 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L269-L288) |

Alur:
1. Pengguna memilih file lewat tombol **BUKA KAMERA** (`input#foto_bukti`).
2. Event `change` pada input memicu listener JavaScript.
3. Listener memanggil `FileReader.readAsDataURL(file)`.
4. Saat `reader.onload` selesai, `src` pada `img#foto-preview` diisi data gambar, class `hidden` dilepas dari gambar, dan `hidden` ditambahkan ke `svg#foto-placeholder`.
5. Teks `p#file-name` diganti menjadi ukuran file. Halaman tidak reload sama sekali.

### C2 — Validasi client-side dengan pesan error sebelum submit

File: `resources/views/pelapor/pengaduan/create.blade.php`

| Bagian | Baris | Link |
|---|---|---|
| Elemen pesan error `<p id="err-...">` | L43, L61, L73, L108 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L43) |
| `showError()` dan `clearError()` | L168–L195 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L168-L195) |
| `validateFoto()` dan `validateForm()` | L197–L266 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L197-L266) |
| Guard `submit`: `e.preventDefault()` dan status loading | L292–L300 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/pengaduan/create.blade.php#L292-L300) |

Alur:
1. Pengguna klik **KIRIM PENGADUAN**.
2. Event `submit` ditangkap listener form.
3. `validateForm()` memeriksa lokasi, kategori, deskripsi (minimal 10 karakter), dan foto (wajib, harus gambar, maks 2MB).
4. Tiap field yang salah: `showError()` mengisi teks pesan, melepas `hidden`, lalu memberi border merah `#dc2626` dan latar `#fef2f2` lewat inline style.
5. Field pertama yang salah mendapat fokus (`firstInvalid.focus()`).
6. Jika ada yang salah, `e.preventDefault()` menahan submit sehingga tidak ada request ke server dan tombol tetap `KIRIM PENGADUAN`.
7. Saat pengguna memperbaiki input, event `input`/`change` memanggil `clearError()` sehingga pesan dan warna merah hilang.

### C3 — Ambil data async (fetch) lalu render ulang tabel

File: `resources/views/pelapor/dashboard.blade.php`

| Bagian | Baris | Link |
|---|---|---|
| `fetchPengaduan()`: `fetch`, cek `response.ok`, `json()`, render baris tabel | L196–L250 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/dashboard.blade.php#L196-L250) |
| Listener input (debounce 300 ms), filter status, retry | L252–L259 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/dashboard.blade.php#L252-L259) |
| Endpoint JSON + simulasi galat server | `routes/web.php` L122–L126 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/routes/web.php#L122) |

Alur:
1. Pengguna mengetik di kotak cari.
2. Event `input` menjalankan debounce 300 ms, lalu memanggil `fetchPengaduan(false)`.
3. Fungsi menyusun `URLSearchParams` (`q`, `status`, `simulate_error`) dan memanggil `fetch()` dengan header `Accept: application/json`.
4. Respons diubah dengan `response.json()`, lalu `result.data` dipetakan menjadi baris `<tr>` (tanggal, lokasi, kategori, badge status) dan dimasukkan ke `tableBody.innerHTML`.
5. Tabel ditampilkan kembali. Tidak ada reload halaman.

### C4 — State loading, empty, dan error

File: `resources/views/pelapor/dashboard.blade.php`

| State | Baris | Link |
|---|---|---|
| Loading (spinner + teks "Memuat data...") | L89–L93 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/dashboard.blade.php#L89-L93) |
| Error + tombol "Coba Lagi" | L95–L104 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/dashboard.blade.php#L95-L104) |
| Empty (komponen `x-empty-state`) | L106–L113 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/dashboard.blade.php#L106-L113) |
| Logika tampil/sembunyi tiap state | L196–L250 | [buka](https://github.com/irfanaji0104-spec/Sistem-Pelaporan/blob/main/resources/views/pelapor/dashboard.blade.php#L196-L250) |

Alur:
1. `fetchPengaduan()` menampilkan `#loadingState` dan menyembunyikan tabel, error, dan empty.
2. Jika respons tidak OK, `throw` terjadi dan blok `catch` menyembunyikan loading lalu menampilkan `#errorState` berisi pesan status dari server.
3. Jika data kosong, `#emptyState` ditampilkan.
4. Jika ada data, loading disembunyikan dan tabel ditampilkan.

---

## 2. Video demo

Video utama untuk dikumpulkan (4 menit 43 detik, rekaman layar asli, tanpa suara):

| File | Isi | Unduh |
|---|---|---|
| `bukti/video-demo-c1-c4.mp4` | Alur lengkap: pembuka (nama karya dan masalah), login akun contoh, dashboard, pencarian tanpa reload, state loading dan data kosong, server galat 500 lalu Coba Lagi, kirim form kosong (4 pesan error), perbaikan isian satu per satu, pratinjau foto, lalu bagian kode kunci beserta alasannya. Daftar menit ada di `bukti/SCRIPT-NARASI.md`. | [unduh video utama](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/video-demo-c1-c4.mp4) |

Narasi belum direkam. Naskah per menit ada di [`bukti/SCRIPT-NARASI.md`](bukti/SCRIPT-NARASI.md); unggah hasilnya ke YouTube (Unlisted) atau Google Drive (akses siapa saja yang punya tautan).

Rekaman pendek pendukung (30–40 detik):

| File | Isi | Unduh |
|---|---|---|
| `bukti/video-c2-validasi-form.webm` | Klik **KIRIM PENGADUAN** dengan form kosong → 4 pesan error merah muncul, halaman tidak pindah. Lalu lokasi, kategori, dan deskripsi diisi → pesan error hilang satu per satu, tinggal error foto. | [unduh video C2](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/video-c2-validasi-form.webm) |
| `bukti/video-c3-c4-dashboard.webm` | Klik **Tes Error** → state error "Gagal Memuat Data" + tombol Coba Lagi. Klik Coba Lagi → tabel terisi lagi dari server. Ketik `zzz` → state empty "Data pengaduan tidak ditemukan". Ketik `Perpustakaan` → tabel terisi 1 baris hasil pencarian. | [unduh video C3/C4](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti/video-c3-c4-dashboard.webm) |

Bukti pendukung dari log browser saat perekaman:

```
GET /pelapor/pengaduan/search?q=&status=&simulate_error=1 → 500 (Fetch)
GET /pelapor/pengaduan/search?q=&status=&simulate_error=0 → 200 (Fetch)
GET /pelapor/pengaduan/search?q=zzz&status=&simulate_error=0 → 200 (Fetch)
GET /pelapor/pengaduan/search?q=Perpustakaan&status=&simulate_error=0 → 200 (Fetch)
```

Video berformat `.webm` (bisa diputar di Chrome/Edge/VLC). Halaman GitHub tidak memutar video langsung; klik tautan **unduh** di tabel di atas.

Screenshot C2 (4 pesan error merah saat form kosong dikirim):

![Screenshot validasi C2](https://raw.githubusercontent.com/irfanaji0104-spec/Sistem-Pelaporan/main/bukti-c2-validasi.png)

---

## 3. Riwayat commit fitur interaktif

```
9b70c3d  feat: tambah validasi client-side dan pesan error pada form ajukan pengaduan
cb905e0  feat: tambah pencarian asinkron fetch API dan state loading/empty/error
185b79d  feat: tambah validasi client-side JavaScript pada form login
60f031d  feat: tambah fitur show/hide password pada halaman login
```
