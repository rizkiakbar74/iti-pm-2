# Responsive Rules — ITI Project Manager

## Breakpoint Definition

| Breakpoint | Range | Layout | Navigasi | Grid |
|------------|-------|--------|----------|------|
| Mobile | 320px – 767px | 1 kolom | Bottom nav | 1 kolom |
| Tablet | 768px – 1023px | 2 kolom | Bottom nav (sidebar hidden) | 2 kolom |
| Desktop | 1024px – 1439px | Sidebar + content | Sidebar | 3–4 kolom |
| Large | 1440px+ | Wider sidebar + content | Sidebar | 5 kolom |

## Breakpoint Strategy

- **Mobile-first CSS:** Tulis base styles untuk mobile, lalu tambah breakpoint untuk desktop
- Gunakan `min-width` untuk desktop breakpoints
- Contoh: `@media (min-width: 768px) { ... }`

## Grid System

Gunakan Tailwind CSS responsive prefixes:

```
grid-cols-1        → Mobile (default)
sm:grid-cols-2     → 640px+
md:grid-cols-2     → 768px+ (tablet)
lg:grid-cols-3     → 1024px+ (desktop)
xl:grid-cols-4     → 1280px+
2xl:grid-cols-5    → 1536px+ (large)
```

- **Mobile:** `grid-cols-1` — satu kolom penuh
- **Tablet:** `sm:grid-cols-2` — dua kolom
- **Desktop:** `lg:grid-cols-3` atau `lg:grid-cols-4`
- **Large:** `xl:grid-cols-5` untuk dashboard KPI

## Container

- **Tidak ada max-width** — gunakan fluid layout
- **Padding kiri-kanan:**
  - Mobile: `16px`
  - Tablet: `24px`
  - Desktop: `32px`
- Konten mengikuti lebar viewport dengan padding yang cukup

## Navigasi Behavior

### Mobile (320px – 767px)
- Bottom navigation: 5 items (Dashboard, Project, Task, Kalender, Profil)
- Header: sticky dengan logo + hamburger + notifikasi
- Drawer: slide from left untuk navigasi lengkap

### Tablet (768px – 1023px)
- Bottom navigation tetap tampil
- Sidebar tersembunyi (hidden)
- Konten: 2 kolom grid

### Desktop (1024px – 1439px)
- Sidebar tampil dengan navigasi lengkap
- Bottom navigation disembunyikan
- Konten: 3–4 kolom grid

### Large (1440px+)
- Sidebar lebih lebar (opsional, bisa tetap sama)
- Konten: 4–5 kolom grid
- Lebih banyak informasi tampil secara bersamaan

## Component Behavior Across Breakpoints

### Tables
- **Mobile:** Konversi ke card layout
- **Tablet:** Card layout atau compact table
- **Desktop:** Full table dengan semua kolom

### Forms
- **Mobile:** Full width inputs, stacked layout
- **Tablet:** 2 kolom inputs (jika memungkinkan)
- **Desktop:** Multi-column form layout

### Cards
- **Mobile:** Full width, single column
- **Tablet:** 2 cards per row
- **Desktop:** 3–4 cards per row
- **Large:** 4–5 cards per row

### KPI Cards
- **Mobile:** 4 kolom kecil (value + label compact)
- **Tablet:** 4 kolom atau 2×2 grid
- **Desktop:** 4 kolom dalam satu baris
- **Large:** 4–5 kolom dengan lebih banyak spacing

## Spacing Adjustments

| Element | Mobile | Tablet | Desktop |
|---------|--------|--------|---------|
| Page padding | 16px | 24px | 32px |
| Card gap | 12px | 16px | 16–20px |
| Section gap | 24px | 32px | 40px |
| Card padding | 14px | 16px | 20px |
