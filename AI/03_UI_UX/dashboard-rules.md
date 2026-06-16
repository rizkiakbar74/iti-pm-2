# Dashboard Rules — ITI Project Manager

## Prinsip Utama

Dashboard harus **fokus pada KPI dan action** — bukan sekadar menampilkan data. Setiap elemen harus menjawab: "Apa yang perlu user lakukan sekarang?"

## Mobile Layout

```
┌─────────────────────────┐
│       Header            │
├─────────────────────────┤
│   Hero Section          │
│   ─ Greeting            │
│   ─ "Buat Project" (🟠) │
│   ─ "Lihat Deadline"    │
├─────────────────────────┤
│   KPI Grid (4 kolom)    │
│   [Proj][Task][Done][Due]│
├─────────────────────────┤
│   Project Terbaru       │
│   ─── card ───          │
│   ─── card ───          │
│   ─── card ───          │
├─────────────────────────┤
│   Task Mendatang        │
│   ─── card ───          │
│   ─── card ───          │
├─────────────────────────┤
│     Bottom Nav          │
└─────────────────────────┘
```

### Hero Section (Mobile)
- Greeting: "Selamat pagi, [Nama]" atau "Halo, [Nama]"
- 2 tombol CTA:
  - **"Buat Project"** — background Orange `#f15a24`, text white
  - **"Lihat Deadline"** — outline style, border Navy
- Background: Navy gradient atau solid Navy

### KPI Cards (Mobile)
- 4 kartu dalam satu baris (grid-cols-4)
- Setiap kartu:
  - Value: **27px, black, font-weight 700**
  - Label: **13px, gray**
  - Trend indicator: panah hijau (naik) atau merah (turun)
- Contoh: "12" (value) + "Project" (label) + "↑ 2" (trend)

### Project Terbaru (Mobile)
- Card-based, maksimal 3–5 item
- Setiap card: nama project, progress bar, status badge
- Tap untuk detail project

### Task Mendatang (Mobile)
- Card-based dengan deadline indicator
- Setiap card: judul task, deadline, status, assignee
- Warna badge: hijau (selesai), kuning (in progress), merah (overdue)

## Desktop Layout

```
┌──────┬──────────────────────────────────────┐
│      │  Search Bar  │  🔔 Notifikasi        │
│  S   ├──────────────────────────────────────┤
│  I   │  [Proj] [Task] [Done] [Overdue]      │
│  D   │  Overview Cards (4 kolom)            │
│  E   ├──────────────────────────────────────┤
│  B   │  [Progress Chart]  │  [Donut Chart]  │
│  A   │  Line chart        │  Status distrib │
│  R   ├──────────────────────────────────────┤
│      │  [Projects Table]  │  [Deadlines]    │
└──────┴──────────────────────────────────────┘
```

### Header Area (Desktop)
- **Search bar:** Full width atau max-width 400px
- **Notifikasi:** Ikon lonceng dengan badge counter
- Posisi: top of content area, setelah sidebar

### Overview Cards (Desktop)
- 4 kartu dalam satu baris (grid-cols-4)
- Setiap kartu:
  - Ikon (kiri)
  - Value: **27px, black, font-weight 700**
  - Label: **13px, gray**
  - Trend indicator (opsional)
- Shadow: `0 5px 18px rgba(15,23,42,0.055)`

### Charts Section (Desktop)
- **Line Chart:** Progress project dari waktu ke waktu
  - X-axis: bulan/minggu
  - Y-axis: persentase atau jumlah
  - Warna line: Orange `#f15a24`
- **Donut Chart:** Status distribution
  - Segmen: Selesai (hijau), In Progress (kuning), Belum Mulai (abu), Overdue (merah)
  - Center text: total jumlah

### Tables Section (Desktop)
- **Projects Table:**
  - Kolom: Nama Project, Status, Progress, Deadline, Aksi
  - Sortable headers
  - Pagination atau scroll
- **Deadlines Table:**
  - Kolom: Task, Project, Deadline, Assignee, Status
  - Highlight baris overdue dengan warna merah

## KPI Cards — Detail

| KPI | Value | Label | Trend |
|-----|-------|-------|-------|
| Total Project | Angka absolut | "Project" | ↑/↓ dari bulan lalu |
| Task Aktif | Angka absolut | "Task" | ↑/↓ dari minggu lalu |
| Selesai | Persentase atau angka | "Selesai" | ↑/↓ dari kemarin |
| Overdue | Angka absolut | "Overdue" | ↑/↓ dari kemarin |

- **Value:** `font-size: 27px`, `color: black`, `font-weight: 700`
- **Label:** `font-size: 13px`, `color: gray`
- **Trend:** `font-size: 12px`, hijau untuk positif, merah untuk negatif

## Action Buttons

| Tombol | Warna | Posisi | Keterangan |
|--------|-------|--------|------------|
| "Buat Project" | Orange `#f15a24` | Hero (mobile), header (desktop) | Primary CTA |
| "Lihat Deadline" | Outline (border Navy) | Hero (mobile) | Secondary CTA |

## Data Source

- **Semua angka dari database** — bukan dummy data
- Query langsung dari backend API
- Tidak ada hard-coded values di frontend

## Auto-refresh

- **Tidak ada auto-refresh**
- Manual refresh only — tombol refresh atau pull-to-refresh di mobile
- Alasan: hemat resource, hindari unexpected UI changes

## Loading & Empty States

- **Loading:** Skeleton screen atau spinner saat data dimuat
- **Empty state:** Ilustrasi + pesan "Belum ada data" + CTA jika applicable
- **Error state:** Pesan error + tombol retry
