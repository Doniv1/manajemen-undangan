# Manajemen Undangan Pernikahan Digital

Aplikasi manajemen undangan pernikahan digital berbasis web yang dibangun menggunakan **Laravel 12**, **Tailwind CSS**, dan **Alpine.js**. Aplikasi ini memungkinkan pengguna untuk membuat undangan digital, mengelola tamu, melacak kehadiran (RSVP), dan menggunakan fitur check-in berbasis QR Code pada hari acara.

## 🚀 Fitur Utama

- **Dashboard Admin**: Statistik ringkas mengenai total tamu, kehadiran, dan ucapan.
- **Manajemen Undangan**:
    - Edit informasi mempelai (Pria & Wanita).
    - Atur jadwal & lokasi acara (Akad & Resepsi) dengan integrasi Google Maps.
    - Upload foto galeri & musik latar.
    - Kustomisasi tema & teks kutipan.
- **Manajemen Tamu**:
    - CRUD Tamu (Nama, Kontak, Kategori).
    - Generate & Cetak **QR Code** unik untuk setiap tamu.
- **Tampilan Undangan (Frontend)**:
    - Desain responsif & modern.
    - Hitung mundur (Countdown) acara.
    - Form **RSVP** & **Ucapan Doa** (Wishes).
    - Galeri foto & Informasi amplop digital (Gift).
- **Sistem Kehadiran (Event Day)**:
    - **Scanner QR Code** untuk check-in tamu saat acara.
    - Pencatatan waktu kehadiran otomatis.
- **Laporan**:
    - Export data kehadiran ke Excel/PDF (Fitur report).

## 🛠️ Teknologi yang Digunakan

- **Backend**: Laravel 12.x, PHP 8.2+
- **Frontend**: Blade Templates, Alpine.js, Tailwind CSS
- **Database**: MySQL / MariaDB
- **Build Tool**: Vite
- **Libraries**:
    - `simplesoftwareio/simple-qrcode`: Generator QR Code.

## ⚙️ Persyaratan Sistem

Pastikan komputer Anda telah terinstall:

- [PHP](https://www.php.net/) >= 8.2
- [Composer](https://getcomposer.org/)
- [Node.js](https://nodejs.org/) & NPM
- [MySQL](https://www.mysql.com/)

## 📥 Instalasi & Konfigurasi

Ikuti langkah-langkah berikut untuk menjalankan project di komputer lokal:

1. **Clone Repository**

    ```bash
    git clone https://github.com/username/manajemen-undangan.git
    cd manajemen-undangan
    ```

2. **Install Dependencies**

    ```bash
    composer install
    npm install
    ```

3. **Konfigurasi Environment**
   Salin file `.env.example` menjadi `.env`:

    ```bash
    cp .env.example .env
    ```

    Buka file `.env` dan sesuaikan konfigurasi database:

    ```env
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=nama_database_anda
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4. **Generate App Key**

    ```bash
    php artisan key:generate
    ```

5. **Migrasi & Seeding Database**
   Jalankan migrasi untuk membuat tabel dan mengisi data awal (User Admin & Contoh Undangan):

    ```bash
    php artisan migrate --seed
    ```

6. **Link Storage**
   Agar file gambar/foto dapat diakses publik:

    ```bash
    php artisan storage:link
    ```

7. **Jalankan Aplikasi**
   Buka dua terminal terpisah untuk menjalankan server Laravel dan Vite (untuk assets):

    **Terminal 1:**

    ```bash
    php artisan serve
    ```

    **Terminal 2:**

    ```bash
    npm run dev
    ```

## 🖥️ Cara Penggunaan

### 1. Login Admin

Akses halaman login di `http://127.0.0.1:8000/login` atau `http://127.0.0.1:8000/admin`.
Gunakan kredensial default dari seeder:

- **Email**: `admin@example.com`
- **Password**: `password`

### 2. Dashboard & Setup Undangan

Setelah login, Anda akan diarahkan ke Dashboard.

- Masuk ke menu **Undangan** untuk melengkapi data mempelai, lokasi, dan waktu acara.
- Upload foto sampul dan foto mempelai.

### 3. Kelola Tamu

- Masuk ke menu **Tamu**.
- Tambah tamu secara manual atau gunakan fitur Import.
- Anda bisa mencetak QR Code tamu untuk diselipkan di undangan fisik.
- Link undangan personal untuk tamu: `http://127.0.0.1:8000/undangan/slug-undangan/nama-tamu`.

### 4. Tampilan Tamu (Frontend)

Tamu dapat mengakses undangan melalui link yang diberikan.

- Tamu dapat mengisi **RSVP** (Hadir/Tidak).
- Tamu dapat mengirimkan **Ucapan**.
- Tamu akan mendapatkan **QR Code** akses masuk setelah konfirmasi kehadiran.

### 5. Check-in (Hari H)

- Admin/Penerima tamu membuka menu **Scanner QR**.
- Scan QR Code yang ditunjukkan tamu.
- Status tamu otomatis berubah menjadi "Hadir" dan waktu kedatangan tercatat.

## 📂 Struktur Folder Penting

- `app/Http/Controllers/Admin`: Logika backend untuk dashboard admin.
- `app/Models`: Model database (User, Invitation, Guest, dll).
- `resources/views/admin`: File view (Blade) untuk halaman admin.
- `resources/views/invitation`: File view untuk halaman undangan publik (Tema).
- `routes/web.php`: Definisi routing aplikasi.

## 🤝 Kontribusi

Silakan buat _Pull Request_ atau _Issue_ jika menemukan bug atau ingin menambahkan fitur baru.

---

Dibuat dengan ❤️ untuk pernikahan Anda.
