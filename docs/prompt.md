# Lampiran: Prompt OpenCode

## A. Prompt Frontend (Tahap 8)

### Prompt 8A: keputusan desain dan fondasi data

```text
Baca AGENTS.md, docs/PRD.md, dan design/. PRD dan AGENTS.md adalah sumber
kebenaran; design/ hanya acuan tata letak dan gaya.

Keputusan atas konflik desain:
1. Kategori peserta hanya 4 nilai PRD: mahasiswa, dokter, tenaga_kesehatan, umum.
2. Buang semua unsur SKP, sertifikat, dan pengiriman email.
3. Tidak ada moderator. Hanya satu pembicara (speaker).
4. Form kelola webinar harus memuat semua field PRD. Kuota boleh kosong,
   minimal 1 jika diisi. Ada aksi hapus.
5. Login tanpa "Lupa kata sandi" dan "Ingat perangkat ini".
6. Tautan footer berasal dari tabel site_links.
7. Navbar publik memuat Profil dan Pengumuman.
8. Sidebar admin memuat semua modul PRD dan menyesuaikan role.
9. Halaman pendaftar menampilkan tanggal daftar dan aksi hapus.
10. Kalender memakai ?bulan= dengan data database, tanpa data dummy di JavaScript.
11. Abaikan mode gelap, font mono, bayangan biru, dan warna di luar palet.

Tugas tahap ini:
- Migration, model, relasi, factory, dan seeder untuk semua tabel di PRD.
- Seeder berisi contoh yang masuk akal dalam bahasa Indonesia, termasuk webinar
  yang dibuka, penuh, lewat batas, selesai, dan draf.
- Layout publik (navbar, menu hamburger, footer) dan Blade component
  (tombol, kartu, label status) sesuai gaya di AGENTS.md.
Jangan membuat halaman lain dulu. Tampilkan rencana dan tunggu persetujuan.
```

### Prompt 8B: beranda dan halaman informasi

```text
Lanjutkan tahap 8. Bangun halaman publik: beranda, profil visi-misi, program
studi (daftar dan detail), fasilitas, berita (daftar, detail, pencarian judul),
dan pengumuman (daftar dan detail).
- Semua data dari database. Draf tidak tampil.
- Daftar memakai paginasi. Pencarian memakai whereLike.
- Kategori berita dan "waktu baca" tidak ada.
- Rapi pada lebar 360 px dan 1366 px tanpa scroll horizontal.
Tampilkan rencana dan tunggu persetujuan.
```

### Prompt 8C: kalender webinar

```text
Lanjutkan tahap 8. Bangun halaman kalender webinar dan detail webinar.
- Kalender bulanan dengan navigasi ?bulan=YYYY-MM. Parameter tidak valid jatuh
  ke bulan berjalan.
- Di 360 px kalender menjadi daftar per tanggal.
- Label status: Dibuka, Penuh, Ditutup, Selesai.
- Detail webinar menampilkan sisa kuota, batas pendaftaran, dan tampilan form
  pendaftaran. Penyimpanan form dikerjakan di tahap 9.
- Webinar draf menghasilkan 404.
Tampilkan rencana dan tunggu persetujuan.
```

## B. Prompt Backend (Tahap 9)

### Prompt 9A: login dan hak akses

```text
Lanjutkan proyek sesuai AGENTS.md dan docs/PRD.md. Tahap 9A: autentikasi.
- Login dan logout buatan sendiri dengan Blade, tanpa starter kit, tanpa
  registrasi, tanpa "lupa kata sandi" dan "ingat perangkat".
- Batasi 5 percobaan login gagal.
- Role admin dan editor memakai Policy atau Gate, ditolak dengan 403.
- Layout admin dengan sidebar yang menyesuaikan role, dan dashboard ringkasan.
- Seeder satu akun admin dan satu editor. Email dan password dibaca dari .env
  lewat config, jangan ditulis di kode. Tambahkan nama variabelnya (tanpa
  nilai) ke .env.example.
Tampilkan rencana dan tunggu persetujuan.
```

### Prompt 9B: CRUD konten

```text
Tahap 9B: CRUD admin untuk berita, pengumuman, hero slider, sambutan,
visi-misi, program studi, fasilitas, tautan, dan pengguna.
- Editor hanya berita dan pengumuman. Modul lain 403.
- Validasi dengan Form Request, paginasi pada semua daftar, slug unik otomatis.
- Unggah gambar maksimal 2 MB, hanya berkas gambar. Simpan lewat disk bawaan
  dari konfigurasi (jangan menulis nama disk di controller), supaya nanti bisa
  dipindah ke Supabase Storage.
- Konfirmasi sebelum menghapus. Admin tidak bisa menghapus akunnya sendiri.
Tampilkan rencana dan tunggu persetujuan.
```

### Prompt 9C: modul khusus webinar

```text
Tahap 9C: modul webinar sesuai PRD bagian 7.
- CRUD webinar dengan semua field, termasuk poster.
- Form pendaftaran publik menyimpan data lewat Form Request. Cek batas waktu,
  email ganda, dan kuota dalam satu transaksi dengan lockForUpdate.
- Batasi kirim form 5 kali per menit. Tampilkan pesan berhasil.
- Halaman pendaftar (admin saja): daftar berpaginasi, ubah status, hapus.
Tampilkan rencana dan tunggu persetujuan.
```

### Prompt 9D: pengujian

```text
Tahap 9D: tulis feature test untuk semua butir di PRD bagian 12, lalu jalankan
php artisan test. Jika ada yang gagal, jelaskan penyebabnya dan perbaiki
aplikasinya, jangan melemahkan test. Terakhir jalankan npm run build.
```