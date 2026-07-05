# Undangan Pernikahan — Website 3D dengan Panel Admin

Website undangan pernikahan interaktif dengan elemen 3D (Three.js), lengkap dengan
panel admin tersembunyi untuk mengubah seluruh konten: nama mempelai, foto, teks,
warna tema, musik latar, alamat acara, info hadiah/QRIS, galeri foto, dan melihat
RSVP dari tamu — semua tanpa perlu menyentuh kode.

## 1. Persyaratan

- XAMPP (Apache + MySQL/MariaDB + PHP 7.4 atau lebih baru) — https://www.apachefriends.org
- Browser modern (Chrome, Edge, Firefox terbaru) untuk tampilan 3D terbaik

## 2. Instalasi

1. **Salin folder project**
   Salin seluruh folder `wedding-invitation` ke dalam folder `htdocs` XAMPP Anda, misalnya:
   - Windows: `C:\xampp\htdocs\wedding-invitation`
   - macOS/Linux: `/Applications/XAMPP/htdocs/wedding-invitation` atau `/opt/lampp/htdocs/wedding-invitation`

2. **Nyalakan Apache & MySQL**
   Buka XAMPP Control Panel, klik **Start** pada modul **Apache** dan **MySQL**.

3. **Buat database**
   - Buka `http://localhost/phpmyadmin`
   - Klik menu **Import**
   - Pilih file `database.sql` yang ada di dalam folder project ini
   - Klik **Go / Kirim**
   - Database `wedding_invitation` beserta seluruh tabel akan otomatis terbuat.

4. **Cek konfigurasi koneksi (opsional)**
   Buka file `config/database.php`. Secara default sudah sesuai dengan XAMPP standar:
   ```php
   DB_HOST = localhost
   DB_NAME = wedding_invitation
   DB_USER = root
   DB_PASS = (kosong)
   ```
   Ubah jika MySQL Anda memakai user/password berbeda.

5. **Buka website**
   Akses di browser: `http://localhost/wedding-invitation/`

## 3. Masuk ke Panel Admin (Tersembunyi)

Panel admin tidak ditautkan di halaman manapun pada website — akses langsung melalui URL:

```
http://localhost/wedding-invitation/admin/login.php
```

**Akun default (dibuat otomatis saat pertama kali dibuka):**
- Username: `admin`
- Password: `admin123`

> ⚠️ **Penting:** segera ganti username & password melalui menu **Akun Admin**
> setelah login pertama kali. Untuk keamanan tambahan, Anda juga bisa mengganti
> nama folder `admin` menjadi nama lain yang hanya Anda ketahui (misalnya
> `admin` → `kelola-x9f2`), lalu sesuaikan tautan yang Anda simpan sendiri.

## 4. Yang Bisa Diubah Melalui Panel Admin

| Menu | Fungsi |
|---|---|
| **Konten & Mempelai** | Nama & nama panggilan mempelai, keterangan orang tua, kalimat sampul, kutipan pembuka, kisah cinta, pesan penutup |
| **Foto** | Unggah foto mempelai pria, mempelai wanita, dan foto sampul |
| **Acara & Lokasi** | Tanggal, jam, nama tempat, alamat akad & resepsi, tautan Google Maps |
| **Galeri Foto** | Unggah banyak foto sekaligus, hapus foto yang tidak diinginkan |
| **Musik & Tema** | Unggah musik latar (MP3/OGG/WAV), atur warna utama/emas/latar website |
| **Hadiah Digital** | Nama bank, nomor rekening, atas nama, kode QRIS/barcode, alamat kirim kado |
| **RSVP & Ucapan** | Lihat daftar tamu yang konfirmasi kehadiran beserta ucapan, hapus data, lihat ringkasan jumlah tamu |
| **Akun Admin** | Ganti username & password login admin |

Semua perubahan langsung tampil di halaman undangan setelah disimpan — tidak perlu edit kode.

## 5. Fitur Website Undangan

- **Sampul interaktif** dengan animasi 3D (cincin emas berputar & kuntum melayang menggunakan Three.js) dan tombol "Buka Undangan"
- **Hitung mundur** otomatis menuju hari resepsi
- **Nama tamu otomatis** — bagikan tautan dengan format `index.php?to=Nama+Tamu` agar nama tamu muncul di sampul undangan
- **Galeri foto** dengan lightbox (klik untuk memperbesar, navigasi kiri/kanan)
- **RSVP & ucapan** tersimpan ke database dan langsung tampil di halaman
- **Info hadiah digital** dengan tombol salin nomor rekening & kode QRIS
- **Musik latar** dengan tombol putar/jeda mengambang
- Desain responsif — tampil rapi di HP maupun desktop

### Membagikan undangan dengan nama tamu
```
http://localhost/wedding-invitation/index.php?to=Bapak+Joko+Susilo
```
Setelah dipublikasikan ke hosting, ganti `http://localhost/wedding-invitation` dengan
domain Anda.

## 6. Struktur Folder

```
wedding-invitation/
├── index.php                 → Halaman utama undangan
├── rsvp_submit.php           → Endpoint pengiriman RSVP
├── database.sql              → Skema & data awal database
├── config/database.php       → Konfigurasi koneksi database
├── includes/functions.php    → Fungsi bantuan (settings, upload, dll)
├── assets/css/style.css      → Gaya tampilan utama
├── assets/js/three-scene.js  → Animasi 3D (Three.js)
├── assets/js/main.js         → Interaksi (countdown, lightbox, RSVP, musik)
├── uploads/                  → Tempat penyimpanan foto, musik, barcode yang diunggah
└── admin/
    ├── login.php              → Halaman login (URL tersembunyi)
    ├── dashboard.php          → Panel kendali seluruh konten
    ├── save_settings.php      → Simpan pengaturan teks/foto/musik
    ├── gallery_upload.php     → Unggah foto galeri
    ├── gallery_delete.php     → Hapus foto galeri
    ├── rsvp_delete.php        → Hapus data RSVP
    ├── change_password.php    → Ganti akun admin
    └── assets/admin.css       → Gaya tampilan panel admin
```

## 7. Memindahkan ke Hosting (Opsional, saat sudah siap online)

1. Unggah seluruh folder ke public_html hosting Anda (mendukung PHP + MySQL).
2. Buat database MySQL baru dari cPanel, lalu impor `database.sql`.
3. Sesuaikan `config/database.php` dengan kredensial database dari hosting Anda.
4. Pastikan folder `uploads/` memiliki izin tulis (CHMOD 755 atau 775).
5. Ganti nama folder `admin` menjadi sesuatu yang unik untuk keamanan tambahan.

## 8. Tips Keamanan

- Segera ganti password admin default.
- Jangan bagikan URL panel admin ke orang lain.
- Cadangkan (backup) database secara berkala melalui phpMyAdmin > Export.
- Untuk produksi/publik, sebaiknya aktifkan HTTPS di hosting Anda.

---

Selamat mempersiapkan hari bahagia Anda! 💛
