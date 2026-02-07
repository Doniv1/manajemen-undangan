# Wedding Invitation CMS - Implementation Plan

## Overview

Membangun sistem undangan pernikahan digital berbasis Laravel yang terdiri dari:

- **Admin Dashboard** untuk mengelola seluruh konten undangan
- **Frontend Digital Invitation** untuk tamu undangan
- **QR Scanner** untuk sistem kehadiran

Prinsip utama: **"Semua konten yang tampil di frontend WAJIB memiliki form input di admin."**

---

## Technology Stack

| Layer          | Technology                            |
| -------------- | ------------------------------------- |
| Backend        | Laravel 11                            |
| Database       | MySQL/SQLite                          |
| Frontend Admin | Blade + Tailwind CSS                  |
| Frontend Guest | Blade + Tailwind CSS + Alpine.js      |
| QR Code        | `simple-qrcode` package               |
| PDF Export     | `dompdf` package                      |
| Image Export   | `spatie/browsershot` atau HTML Canvas |

---

## Database Schema

```mermaid
erDiagram
    USERS ||--o{ INVITATIONS : manages
    INVITATIONS ||--o{ GUESTS : has
    INVITATIONS ||--o{ GALLERIES : has
    INVITATIONS ||--o{ GIFTS : has
    GUESTS ||--o{ ATTENDANCES : records
    GUEST_CATEGORIES ||--o{ GUESTS : categorizes
```

### Tables

| Table              | Purpose                                        |
| ------------------ | ---------------------------------------------- |
| `users`            | Admin authentication                           |
| `invitations`      | Main invitation data (couple, event, settings) |
| `guests`           | Guest data with QR codes                       |
| `guest_categories` | Guest categorization                           |
| `galleries`        | Photo gallery items                            |
| `gifts`            | Digital gift options (bank/e-wallet)           |
| `attendances`      | Attendance records                             |
| `settings`         | Global app settings                            |

---

## Project Structure

```
d:/project/manajemen-undangan/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── InvitationController.php
│   │   │   │   ├── GuestController.php
│   │   │   │   ├── GalleryController.php
│   │   │   │   ├── GiftController.php
│   │   │   │   ├── ScannerController.php
│   │   │   │   └── ExportController.php
│   │   │   └── InvitationViewController.php
│   │   └── Middleware/
│   ├── Models/
│   │   ├── Invitation.php
│   │   ├── Guest.php
│   │   ├── GuestCategory.php
│   │   ├── Gallery.php
│   │   ├── Gift.php
│   │   └── Attendance.php
│   └── Services/
│       ├── QRCodeService.php
│       └── ExportService.php
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/
│   └── views/
│       ├── admin/
│       │   ├── layouts/
│       │   ├── dashboard.blade.php
│       │   ├── invitation/
│       │   ├── guests/
│       │   ├── gallery/
│       │   ├── gifts/
│       │   └── scanner.blade.php
│       └── invitation/
│           ├── show.blade.php
│           └── partials/
├── public/
│   └── uploads/
└── routes/
    └── web.php
```

---

## Phase Details

### Phase 1: Project Setup

- Laravel 11 installation
- Configure database (MySQL)
- Setup authentication (Breeze/custom)
- Install Tailwind CSS

### Phase 2: Database Migrations

**invitations table:**

- Informasi mempelai (nama pria, wanita, orang tua, foto)
- Informasi acara (tanggal, waktu akad, waktu resepsi, alamat)
- Lokasi (Google Maps link, embed, nama lokasi)
- Musik (file/link, autoplay status)
- Quotes/pesan

**guests table:**

- Nama tamu
- Kategori
- QR Code (auto-generated)
- Slug unik untuk link
- Status kehadiran

**galleries table:**

- Galeri foto dengan ordering

**gifts table:**

- Opsi hadiah digital (bank, e-wallet)

---

### Phase 3: Admin Dashboard

Menu Navigation:

1. Dashboard (statistik)
2. Konten Undangan
   - Informasi Mempelai
   - Informasi Acara
   - Lokasi
   - Musik
   - Quotes
3. Galeri Foto
4. Hadiah Digital
5. Penerima Undangan
6. QR Scanner
7. Export & Print

---

### Phase 4: Admin Content Management

| Frontend Section | Admin Form Fields                              |
| ---------------- | ---------------------------------------------- |
| Cover            | Nama pasangan, foto                            |
| Profil Mempelai  | Nama lengkap pria/wanita, nama orang tua, foto |
| Detail Acara     | Tanggal, waktu akad/resepsi, alamat            |
| Lokasi           | Google Maps link, iframe embed, nama venue     |
| Galeri           | Upload foto, ordering                          |
| Quotes           | Text quotes, ayat                              |
| Musik            | Upload/link musik, autoplay toggle             |
| Hadiah           | Bank/rekening, e-wallet                        |

---

### Phase 5: Guest Management

- CRUD tamu dengan kategori
- Auto-generate QR Code saat create
- Auto-generate slug unik untuk link undangan
- Status tracking (belum hadir, hadir, tidak hadir)

---

### Phase 6: QR Scanner

- HTML5 Camera access dengan `html5-qrcode` library
- Validasi QR terhadap database
- Cek duplicate scan
- Update status kehadiran real-time

---

### Phase 7: Export & Print

- PDF generation dengan DomPDF
- Print preview halaman
- Bulk print dengan pagination

---

### Phase 8: Frontend Invitation

Template undangan dengan sections:

1. **Cover** - Animasi pembuka, nama pasangan
2. **Profil** - Foto & info mempelai
3. **Acara** - Countdown, waktu, tanggal
4. **Lokasi** - Maps embed + button
5. **Galeri** - Slider/grid foto
6. **Quotes** - Ayat/kata mutiara
7. **Hadiah** - Rekening dengan copy button
8. **QR Code** - QR tamu untuk check-in
9. **Music Player** - Floating button play/pause

---

## Verification Plan

### Automated Tests

```bash
# Run PHPUnit tests
php artisan test

# Run specific feature tests
php artisan test --filter=InvitationTest
php artisan test --filter=GuestTest
```

### Manual Verification

1. **Admin Dashboard** - Login, akses semua menu, test form
2. **Content Management** - Isi form, verifikasi di frontend
3. **Guest Management** - Tambah tamu, QR code, link undangan
4. **QR Scanner** - Scan, update status kehadiran
5. **Frontend Invitation** - Akses via link, test semua section

---

## Timeline Estimation

| Phase                           | Estimated Duration |
| ------------------------------- | ------------------ |
| Phase 1-2: Setup & Database     | 2-3 hours          |
| Phase 3-4: Admin Core & Content | 4-5 hours          |
| Phase 5: Guest Management       | 2-3 hours          |
| Phase 6: QR Scanner             | 1-2 hours          |
| Phase 7: Export/Print           | 2-3 hours          |
| Phase 8: Frontend               | 4-5 hours          |
| Phase 9: Testing                | 2-3 hours          |
| **Total**                       | **~18-24 hours**   |
