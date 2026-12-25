# PRD Portal Resmi Fakultas Kedokteran UJANG

Universitas Jagat Nusantara Gerhana (UJANG), Fakultas Kedokteran.

Project UAS nomor 20: kalender webinar dengan form pendaftaran peserta.

## 1. Latar belakang dan tujuan
Portal resmi Fakultas Kedokteran UJANG sebagai pusat informasi bagi calon mahasiswa,
mahasiswa, tenaga kesehatan, dan mitra. Seluruh konten dikelola lewat panel
admin tanpa mengubah kode. Peserta dapat melihat jadwal webinar dan mendaftar
langsung dari portal.

## 2. Pengguna
- Pengunjung: melihat informasi dan mendaftar webinar (tanpa login)
- Editor: mengelola berita dan pengumuman
- Admin: mengelola seluruh konten, webinar, pendaftar, dan pengguna

## 3. Fitur publik
- Beranda: hero slider, sambutan dekan, webinar terdekat (maksimal 3), berita
  terbaru, pengumuman terbaru, program studi, fasilitas
- Profil: visi dan misi
- Program studi: daftar dan detail
- Fasilitas: daftar berpaginasi
- Berita: daftar berpaginasi, detail, pencarian judul
- Pengumuman: daftar berpaginasi dan detail
- **Kalender webinar (modul khusus)**: kalender bulanan, daftar, detail, dan
  form pendaftaran peserta
- Footer: tautan sistem informasi (SIAKAD, e-learning, perpustakaan)

## 4. Fitur admin
Login, logout, dashboard ringkasan, serta CRUD untuk hero slider, sambutan,
visi-misi, berita, pengumuman, program studi, fasilitas, webinar, tautan, dan
pengguna. Admin juga dapat melihat pendaftar tiap webinar, mengubah statusnya,
dan menghapusnya.

## 5. Hak akses
| Modul | Pengunjung | Editor | Admin |
|---|---|---|---|
| Halaman publik dan form pendaftaran | Ya | Ya | Ya |
| Berita dan pengumuman (CRUD) | Tidak | Ya | Ya |
| Webinar (CRUD) dan data pendaftar | Tidak | 403 | Ya |
| Modul lain dan manajemen pengguna | Tidak | 403 | Ya |

Tidak ada registrasi akun publik. Akun dibuat oleh admin.

## 6. Data
| Tabel | Isi |
|---|---|
| users | name, email, password (hash), role (`admin` / `editor`) |
| posts | title, slug unik, body, image, type (`berita` / `pengumuman`), is_published, published_at, user_id |
| pages | title, slug unik (`sambutan`, `visi-misi`), body, image |
| study_programs | name, slug unik, degree, description, image |
| facilities | name, description, image |
| hero_slides | title, subtitle, image, sort_order, is_active |
| site_links | label, url, sort_order |
| **webinars** | title, slug unik, description, speaker, starts_at, ends_at (boleh kosong), location (lokasi atau platform), quota (boleh kosong), registration_deadline, poster, is_published |
| **registrations** | webinar_id, name, email, phone, institution, participant_type, status, created_at |

Relasi: satu webinar memiliki banyak pendaftar. Kombinasi `webinar_id` + `email`
unik. Menghapus webinar ikut menghapus pendaftarnya.

`participant_type`: mahasiswa, dokter, tenaga_kesehatan, umum.
`status`: `terdaftar` (bawaan) atau `dibatalkan`.

## 7. Modul khusus: kalender webinar

### Aturan
- Kalender menampilkan satu bulan dan bisa pindah ke bulan sebelumnya/berikutnya
  (`/webinar?bulan=2027-01`). Parameter tidak valid jatuh ke bulan berjalan.
- Di layar 360 px kalender berubah menjadi daftar.
- Hanya webinar terbit yang tampil. Draf menghasilkan 404.
- Pendaftaran ditutup jika `registration_deadline` sudah lewat atau kuota penuh.
- `registration_deadline` tidak boleh melewati `starts_at`.
- Kuota hanya menghitung pendaftaran berstatus `terdaftar`.
- Daftar webinar mendatang (termasuk 3 kartu di beranda) tidak memuat webinar
  yang sudah dimulai. Di kalender, webinar tersebut tetap tampil berlabel
  "Selesai".
- Kuota kosong berarti tidak terbatas.
- Satu email hanya bisa mendaftar satu kali pada webinar yang sama.
- Data pendaftar hanya bisa dilihat admin.

### Form pendaftaran
Nama, email, nomor HP, instansi, kategori peserta. Semua wajib dan divalidasi
di server. Setelah berhasil, tampil pesan konfirmasi.

## 8. Kebutuhan non-fungsional
Responsif, validasi server dengan Form Request, proteksi CSRF, password
di-hash, paginasi pada semua daftar, slug unik, pembatasan percobaan login
(5 kali), pembatasan kirim form pendaftaran (5 kali per menit), gambar maksimal
2 MB.

## 9. Teknologi
Laravel 13, Blade, Tailwind CSS, Alpine.js (lewat Vite). MySQL di lokal,
PostgreSQL Supabase (Session Pooler, Data API nonaktif) dan Supabase Storage
untuk online, deploy ke Vercel.
Kode harus portabel: pakai Eloquent, hindari SQL khusus MySQL.

## 10. Di luar lingkup
Pembayaran, sertifikat, pengiriman email, akun peserta, PMB, SIAKAD, komentar,
multi-bahasa.

## 11. Kriteria selesai
| # | Fitur | Kriteria selesai |
|---|---|---|
| 1 | Hero slider | Slide aktif tampil sesuai urutan; yang nonaktif tidak |
| 2 | Sambutan dan visi-misi | Perubahan admin langsung tampil di publik |
| 3 | Berita | Terbit tampil; draf tidak tampil |
| 4 | Pencarian | Kata dari judul menampilkan hasil; selain itu "tidak ditemukan" |
| 5 | Prodi dan fasilitas | Data admin tampil lengkap dengan gambar |
| 6 | Slug | Dua judul sama menghasilkan slug berbeda |
| 7 | Login | Kredensial salah ditolak; terkunci setelah 5 kali gagal |
| 8 | Hak akses | Editor membuka manajemen pengguna: 403; berita: berhasil |
| 9 | Unggah gambar | Lebih dari 2 MB atau bukan gambar ditolak |
| 10 | Kalender | Webinar muncul pada tanggal dan bulan yang benar |
| 11 | Pendaftaran | Data valid tersimpan dan muncul pesan berhasil |
| 12 | Email ganda | Pendaftaran kedua dengan email sama ditolak |
| 13 | Kuota | Saat penuh, form ditutup dan kiriman ditolak |
| 14 | Batas waktu | Kiriman setelah batas akhir pendaftaran ditolak |
| 15 | Privasi | Editor dan pengunjung tidak bisa membuka data pendaftar |
| 16 | Responsif | Rapi pada 360 px dan 1366 px, tanpa scroll horizontal |

## 12. Feature test wajib
1. Editor mendapat 403 di manajemen pengguna.
2. Pengunjung berhasil mendaftar webinar.
3. Email ganda ditolak.
4. Kuota penuh ditolak.
5. Pendaftaran setelah batas waktu ditolak.
6. Berita draf tidak tampil.
7. Editor mendapat 403 di data pendaftar.