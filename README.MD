# 🎵 Music Studio - Music Review & Community Platform
**Development Guide & Documentation**

## 📌 Deskripsi Proyek
Music Studio adalah platform komunitas musik berbasis web yang dibangun menggunakan PHP Native. Platform ini berfokus pada kurasi, pengarsipan, dan diskusi mendalam mengenai berbagai rilis musik (dengan fokus pada genre spesifik seperti alternative rock, shoegaze, dan dream pop). Selain fitur ulasan, platform ini juga menyediakan ruang bagi musisi/band independen untuk mengunggah dan membagikan karya mereka.

## 🛠️ Tech Stack & Konvensi
*   **Backend:** PHP Native (versi 8.0+)
*   **Database:** MySQL (Koneksi wajib menggunakan **PDO** untuk keamanan)
*   **Frontend:** HTML5, CSS3 murni (Tema: *Celestial Modern Light*), Vanilla JS (jika diperlukan)
*   **Ikon:** Font Awesome (via CDN)
*   **Keamanan:** `password_hash()` untuk autentikasi, Prepared Statements untuk mencegah SQL Injection.

---

## 📂 Struktur Folder Proyek
Gunakan struktur modular agar kode tidak menumpuk di satu file.

## Aturan Pengembangan (Development Rules)
Jangan Gunakan Framework: Semua penulisan logika harus menggunakan PHP murni tanpa framework (seperti Laravel atau CodeIgniter).

Pisahkan Logika dan Tampilan: Sebisa mungkin letakkan proses pemrosesan formulir (seperti INSERT atau UPDATE) di bagian atas file PHP, dan letakkan tag HTML di bagian bawah.

Validasi Upload: File gambar harus divalidasi ekstensi (.jpg, .png) dan dibatasi maksimal 2MB. File audio dibatasi maksimal 10MB (.mp3, .wav). Gunakan move_uploaded_file().

Desain Terang: CSS harus mengikuti variabel skema warna Celestial Modern Light (--bg-body: #f8fafc;, --primary: #6366f1;). Jangan gunakan tema gelap kecuali diminta mode Dark Mode.

## ROLE
GUEST: Hanya bisa melihat Landing Page, detail album, dan membaca review. Diarahkan ke login.php jika mencoba interaksi.
MEMBER: Bisa menulis ulasan, memberi rating 1-5 bintang, mengelola profil, dan menyimpan album ke koleksi.\
ARTIST: Semua hak Member + Akses ke form upload audio (upload_track.php) dan manajemen metadata lagunya sendiri.
ADMIN: Manajemen CRUD untuk tabel albums, moderasi tabel reviews (menyetujui/menghapus konten Flagged), manajemen users.

```text
Music Studio-music/
│
├── assets/                 # File statis
│   ├── css/
│   │   └── style.css       # File gaya utama (Celestial Modern Light)
│   ├── js/
│   └── img/                # Gambar statis bawaan website
│
├── config/                 # Konfigurasi inti
│   └── database.php        # Script koneksi PDO ke MySQL
│
├── includes/               # Komponen UI yang digunakan berulang
│   ├── header.php          # Tag <head> dan Navbar
│   ├── sidebar.php         # Navigasi samping untuk Dashboard
│   └── footer.php          # Penutup HTML dan script
│
├── uploads/                # Tempat menyimpan file dinamis dari user
│   ├── avatars/            # Foto profil pengguna
│   ├── covers/             # Gambar sampul album
│   └── music/              # File audio (.mp3, .wav) dari Role Artist
│
├── index.php               # Landing Page (Daftar album populer/terbaru)
├── login.php               # Halaman Login
├── register.php            # Halaman Pendaftaran Akun
├── dashboard.php           # Panel utama setelah user login
├── profile.php             # Halaman profil pengguna & koleksi pribadi
├── album_detail.php        # Halaman detail album & kolom komentar
└── upload_track.php        # Form spesifik untuk Role Artist mengunggah lagu