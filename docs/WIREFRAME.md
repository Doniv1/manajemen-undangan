# 🎨 Wireframe UI/UX - Sistem Undangan Digital

> Dokumen ini berisi ASCII wireframe untuk semua halaman utama sistem undangan digital pernikahan.

---

## 📑 Daftar Halaman

| No  | Halaman                                           | Deskripsi                          |
| --- | ------------------------------------------------- | ---------------------------------- |
| 1   | [Guest Invitation Page](#1-guest-invitation-page) | Halaman undangan yang dilihat tamu |
| 2   | [Admin Dashboard](#2-admin-dashboard)             | Overview statistik                 |
| 3   | [Manajemen Tamu](#3-manajemen-tamu)               | CRUD tamu undangan                 |
| 4   | [Broadcast WhatsApp](#4-broadcast-whatsapp)       | Kirim undangan massal              |
| 5   | [QR Scanner](#5-qr-scanner)                       | Check-in hari H                    |
| 6   | [Laporan](#6-laporan)                             | Statistik & export                 |

---

## 1. Guest Invitation Page

Halaman undangan digital yang dilihat oleh tamu. Single-page scrolling dengan animasi.

### 1.1 Cover Section

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                     ♥ THE WEDDING OF ♥                      │
│                                                             │
│                      AHMAD & SITI                           │
│                                                             │
│                 ┌─────────────────────┐                     │
│                 │                     │                     │
│                 │   [Couple Photo]    │                     │
│                 │                     │                     │
│                 └─────────────────────┘                     │
│                                                             │
│            ╭───────────────────────────────╮                │
│            │       Kepada Yth:             │                │
│            │                               │                │
│            │      Bpk/Ibu/Saudara/i        │                │
│            │     ══════════════════        │                │
│            │       BUDI SANTOSO            │                │
│            │     ══════════════════        │                │
│            │                               │                │
│            ╰───────────────────────────────╯                │
│                                                             │
│                  [ 💌 Buka Undangan ]                       │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.2 Couple Section

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│    ┌───────────┐              ┌───────────┐                 │
│    │           │              │           │                 │
│    │ [Foto ♂]  │      &       │ [Foto ♀]  │                 │
│    │           │              │           │                 │
│    └───────────┘              └───────────┘                 │
│       Ahmad                       Siti                      │
│    Putra dari:                 Putri dari:                  │
│   Bpk. X & Ibu. Y            Bpk. A & Ibu. B                │
│                                                             │
│    ♥ "Dan di antara tanda-tanda kekuasaan-Nya..." ♥        │
│                     (QS. Ar-Rum: 21)                        │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.3 Countdown Section

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│               ⏰ Menghitung Hari Bahagia ⏰                  │
│                                                             │
│     ┌──────┐    ┌──────┐    ┌──────┐    ┌──────┐           │
│     │  30  │    │  12  │    │  45  │    │  30  │           │
│     │ Hari │    │ Jam  │    │Menit │    │Detik │           │
│     └──────┘    └──────┘    └──────┘    └──────┘           │
│                                                             │
│                 Minggu, 15 Februari 2026                    │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.4 Event Section

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│    ╭─────────────────────╮    ╭─────────────────────╮       │
│    │    💍 AKAD NIKAH    │    │    🎉 RESEPSI       │       │
│    │                     │    │                     │       │
│    │   Minggu, 15 Feb    │    │   Minggu, 15 Feb    │       │
│    │   08:00 - 10:00     │    │   11:00 - 14:00     │       │
│    │                     │    │                     │       │
│    │   📍 Masjid Al-     │    │   📍 Gedung Melati  │       │
│    │      Fatah          │    │                     │       │
│    │                     │    │                     │       │
│    │  [ 📍 Google Maps ] │    │  [ 📍 Google Maps ] │       │
│    ╰─────────────────────╯    ╰─────────────────────╯       │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.5 Gallery Section

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                   📸 Galeri Foto Kami 📸                    │
│                                                             │
│    ┌───────┐  ┌───────┐  ┌───────┐  ┌───────┐              │
│    │ img 1 │  │ img 2 │  │ img 3 │  │ img 4 │              │
│    └───────┘  └───────┘  └───────┘  └───────┘              │
│    ┌───────┐  ┌───────┐  ┌───────┐  ┌───────┐              │
│    │ img 5 │  │ img 6 │  │ img 7 │  │ img 8 │              │
│    └───────┘  └───────┘  └───────┘  └───────┘              │
│                                                             │
│                     < ● ● ● ● ● >                           │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.6 Wishes Section

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                    💬 Ucapan & Doa 💬                       │
│                                                             │
│   ┌───────────────────────────────────────────────────┐     │
│   │  Nama: [_______________________]                  │     │
│   │  Ucapan: [________________________________]       │     │
│   │                  [ 💌 Kirim Ucapan ]               │     │
│   └───────────────────────────────────────────────────┘     │
│                                                             │
│   ╔═══════════════════════════════════════════════════╗     │
│   ║  👤 Budi - 2 jam lalu                             ║     │
│   ║  "Selamat menempuh hidup baru!"                   ║     │
│   ╠═══════════════════════════════════════════════════╣     │
│   ║  👤 Rina - 5 jam lalu                             ║     │
│   ║  "Barakallah! Semoga sakinah mawaddah..."         ║     │
│   ╚═══════════════════════════════════════════════════╝     │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.8 Gift Section (Amplop Digital)

```
┌─────────────────────────────────────────────────────────────┐
│                                                             │
│                    🎁 Amplop Digital 🎁                     │
│                                                             │
│       Doa restu Anda adalah hadiah terindah.                │
│       Jika ingin memberikan tanda kasih:                    │
│                                                             │
│    ┌─────────────────────┐  ┌─────────────────────┐         │
│    │  🏦 Bank BCA        │  │  🏦 Bank Mandiri    │         │
│    │  1234567890         │  │  0987654321         │         │
│    │  a.n. Ahmad         │  │  a.n. Siti          │         │
│    │    [ 📋 Salin ]     │  │    [ 📋 Salin ]     │         │
│    └─────────────────────┘  └─────────────────────┘         │
│                                                             │
│              ┌───────────────┐                              │
│              │   [QR Code]   │                              │
│              │   ▓▓▓▓▓▓▓▓▓   │                              │
│              │   ▓▓▓▓▓▓▓▓▓   │                              │
│              └───────────────┘                              │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### 1.9 Floating Navigation

```
┌─────────────────────────────────────────────────────────────┐
│                    [FLOATING NAV BAR]                       │
│   ┌───────────────────────────────────────────────────┐     │
│   │   🏠  👫  ⏰  📅  📸  💬  🎁                       │     │
│   └───────────────────────────────────────────────────┘     │
└─────────────────────────────────────────────────────────────┘
```

---

## 2. Admin Dashboard

Overview statistik dan ringkasan data.

```
┌─────────────────────────────────────────────────────────────────────────────┐
│  🎊 Manajemen Undangan                               👤 Admin ▼  🔔  ⚙️   │
├────────────────────┬────────────────────────────────────────────────────────┤
│                    │                                                        │
│  📊 Dashboard  ◄── │   📊 DASHBOARD OVERVIEW                                │
│  ─────────────     │                                                        │
│  👥 Tamu           │   ┌─────────┐ ┌─────────┐ ┌─────────┐ ┌─────────┐      │
│  📅 Acara          │   │   150   │ │   85    │ │   45    │ │   20    │      │
│  🖼️ Galeri         │   │  Total  │ │  Hadir  │ │ Pending │ │  Tidak  │      │
│  💬 Ucapan         │   │  Tamu   │ │   ✅    │ │   ⏳    │ │  Hadir  │      │
│  🎨 Template       │   └─────────┘ └─────────┘ └─────────┘ └─────────┘      │
│  📤 Broadcast      │                                                        │
│  📊 Laporan        │   ┌────────────────────────────────────────────────┐   │
│  ⚙️ Pengaturan     │   │           📈 STATISTIK RSVP                    │   │
│                    │   │                                                │   │
│                    │   │   ████████████████░░░░░░░░  56.7% Hadir        │   │
│                    │   │   ████████░░░░░░░░░░░░░░░░  30%   Pending      │   │
│                    │   │   ████░░░░░░░░░░░░░░░░░░░░  13.3% Tidak        │   │
│                    │   │                                                │   │
│                    │   └────────────────────────────────────────────────┘   │
│                    │                                                        │
│                    │   ┌─────────────────────┐ ┌────────────────────────┐   │
│                    │   │ 📅 ACARA MENDATANG  │ │ 💬 UCAPAN TERBARU      │   │
│                    │   │                     │ │                        │   │
│                    │   │ • Akad Nikah        │ │ "Selamat!" - Budi      │   │
│                    │   │   15 Feb 08:00      │ │ "Barakallah" - Rina    │   │
│                    │   │                     │ │                        │   │
│                    │   │ • Resepsi           │ │                        │   │
│                    │   │   15 Feb 11:00      │ │                        │   │
│                    │   └─────────────────────┘ └────────────────────────┘   │
│                    │                                                        │
└────────────────────┴────────────────────────────────────────────────────────┘
```

---

## 3. Manajemen Tamu

CRUD untuk mengelola daftar tamu undangan.

### 3.1 List View

```
┌─────────────────────────────────────────────────────────────────────────────┐
│  🎊 Manajemen Undangan                               👤 Admin ▼  🔔  ⚙️   │
├────────────────────┬────────────────────────────────────────────────────────┤
│                    │                                                        │
│  📊 Dashboard      │   👥 MANAJEMEN TAMU                                    │
│  ─────────────     │                                                        │
│  👥 Tamu       ◄── │   ┌────────────────────────────────────────────────┐   │
│  📅 Acara          │   │ 🔍 Cari tamu...    │ Filter ▼ │  + Tambah Tamu │   │
│  🖼️ Galeri         │   └────────────────────────────────────────────────┘   │
│  💬 Ucapan         │                                                        │
│  🎨 Template       │   ┌─────────────────────────────────────────────────┐  │
│  📤 Broadcast      │   │ ☑ │ Nama     │ Kategori │ Status │   WA   │ ⚙  │  │
│  📊 Laporan        │   ├───┼──────────┼──────────┼────────┼────────┼────┤  │
│  ⚙️ Pengaturan     │   │ ☐ │ Budi     │ Keluarga │ Hadir  │   ✅   │ ⋮  │  │
│                    │   │ ☐ │ Rina     │ Teman    │ Pending│   ⏳   │ ⋮  │  │
│                    │   │ ☐ │ Adi      │ Rekan    │ Tidak  │   ✅   │ ⋮  │  │
│                    │   │ ☐ │ Maya     │ Keluarga │ Hadir  │   ⏳   │ ⋮  │  │
│                    │   │ ☐ │ Doni     │ VIP      │ Pending│   ❌   │ ⋮  │  │
│                    │   └─────────────────────────────────────────────────┘  │
│                    │                                                        │
│                    │   ⬅ Prev │ 1 │ 2 │ 3 │ ... │ 10 │ Next ➡              │
│                    │                                                        │
│                    │   [ 📤 Import Excel ] [ 📥 Export ] [ 📤 Broadcast ]   │
│                    │                                                        │
└────────────────────┴────────────────────────────────────────────────────────┘
```

### 3.2 Modal Tambah/Edit Tamu

```
┌────────────────────────────────────────────┐
│           + TAMBAH TAMU                    │
│  ──────────────────────────────────        │
│                                            │
│  Nama:        [________________________]   │
│  No. HP:      [________________________]   │
│  Email:       [________________________]   │
│  Kategori:    [ Pilih kategori ▼ ]         │
│  Jumlah:      [ 2 ]                        │
│                                            │
│         [ Batal ]      [ 💾 Simpan ]       │
│                                            │
└────────────────────────────────────────────┘
```

---

## 4. Broadcast WhatsApp

Kirim undangan massal via WhatsApp.

```
┌─────────────────────────────────────────────────────────────────────────────┐
│  🎊 Manajemen Undangan                               👤 Admin ▼  🔔  ⚙️   │
├────────────────────┬────────────────────────────────────────────────────────┤
│                    │                                                        │
│  📊 Dashboard      │   📤 BROADCAST WHATSAPP                                │
│  ─────────────     │                                                        │
│  👥 Tamu           │   ┌────────────────────────────────────────────────┐   │
│  📅 Acara          │   │  TEMPLATE PESAN                                │   │
│  🖼️ Galeri         │   │  ─────────────────                             │   │
│  💬 Ucapan         │   │  Assalamualaikum {nama_tamu},                  │   │
│  🎨 Template       │   │                                                │   │
│  📤 Broadcast  ◄── │   │  Dengan memohon rahmat dan ridho Allah SWT,    │   │
│  📊 Laporan        │   │  kami bermaksud mengundang Bapak/Ibu/Saudara   │   │
│  ⚙️ Pengaturan     │   │  dalam acara pernikahan kami:                  │   │
│                    │   │                                                │   │
│                    │   │  Link: {link_undangan}                         │   │
│                    │   │                                                │   │
│                    │   │  Wassalamualaikum wr. wb.                      │   │
│                    │   └────────────────────────────────────────────────┘   │
│                    │                                                        │
│                    │   PILIH PENERIMA:                                      │
│                    │   ☑ Semua Tamu (150)                                   │
│                    │   ☐ Kategori: [ Pilih ▼ ]                              │
│                    │   ☐ Belum RSVP (45)                                    │
│                    │   ☐ Belum Terkirim (30)                                │
│                    │                                                        │
│                    │              [ 📤 Kirim Broadcast ]                    │
│                    │                                                        │
└────────────────────┴────────────────────────────────────────────────────────┘
```

---

## 5. QR Scanner

Check-in tamu di hari H acara.

```
┌─────────────────────────────────────────────────────────────┐
│                     📱 QR SCANNER                           │
│                      Check-in Tamu                          │
├─────────────────────────────────────────────────────────────┤
│                                                             │
│              ┌────────────────────────┐                     │
│              │                        │                     │
│              │    ┌──────────────┐    │                     │
│              │    │              │    │                     │
│              │    │   [CAMERA]   │    │                     │
│              │    │     📷 🔲    │    │                     │
│              │    │              │    │                     │
│              │    └──────────────┘    │                     │
│              │                        │                     │
│              │  Arahkan QR ke kamera  │                     │
│              └────────────────────────┘                     │
│                                                             │
│   ┌─────────────────────────────────────────────────────┐   │
│   │  ✅ TERAKHIR CHECK-IN                               │   │
│   │  ─────────────────                                  │   │
│   │  👤 Budi      │ Keluarga │ 2 org │ 10:30           │   │
│   │  👤 Rina      │ Teman    │ 1 org │ 10:28           │   │
│   │  👤 Ahmad     │ VIP      │ 3 org │ 10:25           │   │
│   └─────────────────────────────────────────────────────┘   │
│                                                             │
│          Total Check-in: 45 / 150 tamu                      │
│          ████████████████░░░░░░░░░░░░  30%                  │
│                                                             │
└─────────────────────────────────────────────────────────────┘
```

### Check-in Success Modal

```
┌────────────────────────────────────────────┐
│          ✅ CHECK-IN BERHASIL!             │
│  ──────────────────────────────────        │
│                                            │
│            👤 BUDI SANTOSO                 │
│                                            │
│     Kategori: Keluarga                     │
│     Jumlah:   2 orang                      │
│     Meja:     VIP-3                        │
│                                            │
│               [ OK ✓ ]                     │
│                                            │
└────────────────────────────────────────────┘
```

---

## 6. Laporan

Statistik dan export data.

```
┌─────────────────────────────────────────────────────────────────────────────┐
│  🎊 Manajemen Undangan                               👤 Admin ▼  🔔  ⚙️   │
├────────────────────┬────────────────────────────────────────────────────────┤
│                    │                                                        │
│  📊 Dashboard      │   📊 LAPORAN & STATISTIK                               │
│  ─────────────     │                                                        │
│  👥 Tamu           │   FILTER: [ Akad Nikah ▼ ]  Periode: [__] s/d [__]    │
│  📅 Acara          │                                                        │
│  🖼️ Galeri         │   ┌────────────────────────────────────────────────┐   │
│  💬 Ucapan         │   │           📊 STATISTIK KEHADIRAN              │   │
│  🎨 Template       │   │                                                │   │
│  📤 Broadcast      │   │              ╭────────╮                        │   │
│  📊 Laporan    ◄── │   │           ╭──│ 56.7%  │──╮                     │   │
│  ⚙️ Pengaturan     │   │          │   │ HADIR  │   │                    │   │
│                    │   │          │   ╰────────╯   │                    │   │
│                    │   │    30%   │                │  13.3%             │   │
│                    │   │  PENDING │                │ TDK HADIR          │   │
│                    │   │                                                │   │
│                    │   │  ● Hadir: 85  ● Pending: 45  ● Tidak: 20       │   │
│                    │   └────────────────────────────────────────────────┘   │
│                    │                                                        │
│                    │   ┌────────────────────────────────────────────────┐   │
│                    │   │           📈 TREND RSVP HARIAN                 │   │
│                    │   │                               ▄                │   │
│                    │   │                         ▄    ▄█                │   │
│                    │   │                   ▄    ▄█   ▄██                │   │
│                    │   │             ▄    ▄█   ▄██  ▄███                │   │
│                    │   │       ▄    ▄█   ▄██  ▄███ ▄████                │   │
│                    │   │      ▄█   ▄██  ▄███ ▄████ █████                │   │
│                    │   │      ───────────────────────────               │   │
│                    │   │      1/2  2/2  3/2  4/2  5/2  6/2              │   │
│                    │   └────────────────────────────────────────────────┘   │
│                    │                                                        │
│                    │      [ 📥 Export PDF ]    [ 📥 Export Excel ]          │
│                    │                                                        │
└────────────────────┴────────────────────────────────────────────────────────┘
```

---

## 📐 Design Notes

### Warna Tema

| Element    | Color     | Hex       |
| ---------- | --------- | --------- |
| Primary    | Rose Gold | `#B76E79` |
| Secondary  | Cream     | `#FFF8F0` |
| Accent     | Gold      | `#D4AF37` |
| Text Dark  | Charcoal  | `#2D3436` |
| Text Light | White     | `#FFFFFF` |

### Font

- **Heading**: Playfair Display (serif)
- **Body**: Poppins (sans-serif)

### Responsive Breakpoints

| Device  | Width          |
| ------- | -------------- |
| Mobile  | < 640px        |
| Tablet  | 640px - 1024px |
| Desktop | > 1024px       |

---

> **Next Step**: Setelah wireframe disetujui, lanjut ke implementasi dengan Laravel + Tailwind CSS
