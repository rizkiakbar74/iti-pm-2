# Mobile Rules — ITI Project Manager

## Breakpoint

- **Mobile:** `max-width: 767px`
- Semua aturan mobile berlaku untuk viewport di bawah 768px

## Mobile Header

- **Posisi:** Sticky, top
- **Z-index:** 35
- **Tinggi:** 72px
- **Background:** White
- **Konten:** Logo kiri, hamburger menu tengah/kanal, ikon notifikasi kanan
- Tetap terlihat saat scroll

## Mobile Bottom Navigation

- **Posisi:** Fixed, bottom
- **Z-index:** 40
- **Jumlah item:** 5
  1. Dashboard (ikon home)
  2. Project (ikon folder)
  3. Task (ikon checklist)
  4. Kalender (ikon kalender)
  5. Profil (ikon user)
- **Background:** White
- **Shadow:** `0 -4px 16px rgba(15,23,42,0.08)`
- Active state: warna Orange `#f15a24`

## Mobile Drawer (Sidebar)

- **Posisi:** Slide dari kiri
- **Z-index:** 80
- **Background:** Gradient Navy (`#071b38` ke lebih gelap)
- **Konten:** Navigasi lengkap, profile section, logout
- Dapat ditutup dengan swipe ke kiri atau tap di luar drawer

## Touch Targets

- **Minimum tinggi:** 44px untuk semua buttons dan links
- Berlaku untuk semua interactive elements: buttons, links, checkboxes, radio buttons

## Cards (Mobile)

- **Lebar:** Full width (`100%`)
- **Border-radius:** `16px`
- **Padding:** `14–16px`
- **Gap antar cards:** `12px`

## Tables (Mobile)

- **Konversi ke card layout** — tidak ada horizontal scroll
- Setiap baris tabel menjadi satu card
- Label kolom menjadi caption di atas value
- Pertahankan hierarqi data yang jelas

## Forms (Mobile)

- **Inputs:** Full width (`100%`)
- **Min-height:** `44px` untuk semua form inputs
- **Spacing antar field:** `12–16px`
- Labels di atas inputs, bukan placeholder saja

## Floating Action Button (FAB)

- **Tidak digunakan** dalam desain ini
- Gunakan kombinasi **bottom navigation** + **hero CTA buttons** sebagai pengganti
- Hero CTA: tombol utama di bagian atas halaman (misal "Buat Project")

## Dashboard Mobile Layout

```
┌─────────────────────┐
│   Header (sticky)   │
├─────────────────────┤
│  Hero Section       │
│  - Greeting         │
│  - CTA Buttons      │
├─────────────────────┤
│  KPI Grid (4 kolom) │
│  [K1][K2][K3][K4]  │
├─────────────────────┤
│  Project Terbaru    │
│  (card-based)       │
├─────────────────────┤
│  Task Mendatang     │
│  (card-based)       │
├─────────────────────┤
│  Bottom Nav (fixed) │
└─────────────────────┘
```

- **Hero section:** Greeting + 2 tombol CTA ("Buat Project" orange, "Lihat Deadline" outline)
- **KPI grid:** 4 kolom kecil, value besar + label kecil
- **Project terbaru:** Card-based, max 3–5 item
- **Task mendatang:** Card-based dengan deadline indicator
