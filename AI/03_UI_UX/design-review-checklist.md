# Design Review Checklist — ITI Project Manager

Gunakan checklist ini untuk memverifikasi setiap halaman sebelum deployment.

## Warna & Branding

- [ ] Warna konsisten Navy `#071b38` + Orange `#f15a24` di semua halaman
- [ ] Tidak ada warna custom di luar palette yang didefinisikan
- [ ] Active state menggunakan Orange
- [ ] Background menggunakan Navy atau White sesuai konteks

## Mobile Layout

- [ ] Bottom navigation tampil di semua halaman (5 items)
- [ ] Header sticky dengan logo + hamburger + notifikasi
- [ ] Tabel dikonversi ke card layout (tidak ada horizontal scroll)
- [ ] Form inputs min-height 44px
- [ ] Touch targets minimal 44px untuk semua interactive elements
- [ ] Drawer navigation berfungsi (slide from left)
- [ ] Hero section dengan greeting + CTA buttons di dashboard

## Desktop Layout

- [ ] Sidebar tampil dengan navigasi lengkap
- [ ] Bottom navigation disembunyikan
- [ ] Tabel dengan column yang cukup dan tidak terpotong
- [ ] Search bar dan notifikasi terlihat di header
- [ ] Charts (Line + Donut) tampil dengan benar
- [ ] Grid system mengikuti breakpoint (3–4 kolom)

## State & Feedback

- [ ] Semua halaman punya loading state (skeleton/spinner)
- [ ] Error state ditampilkan jika data kosong
- [ ] Empty state dengan ilustrasi + pesan + CTA
- [ ] Success feedback setelah aksi (misal: "Project berhasil dibuat")
- [ ] Confirmation dialog untuk aksi destructive (delete)

## Spacing & Layout

- [ ] Spacing konsisten: gap 12–16px antar elements
- [ ] Padding konsisten: 14–20px untuk cards
- [ ] Section gap konsisten: 24–40px antar sections
- [ ] Tidak ada element yang tumpang tindih
- [ ] Aligned dengan grid system

## Typography

- [ ] Typography hierarchy jelas (heading → body → caption)
- [ ] Heading: 25–30px, black, font-weight 700–900
- [ ] Sub-judul: 14px, gray
- [ ] Body: 13px, dark gray
- [ ] Font family: Inter/system-ui

## Visual Consistency

- [ ] Shadow konsisten: `0 5px 18px rgba(15,23,42,0.055)` untuk cards
- [ ] Border-radius konsisten: 16px untuk cards, 8px untuk buttons
- [ ] Border cards: `1px solid #e8edf3`
- [ ] Icons: SVG inline dengan stroke-width 1.8

## Accessibility

- [ ] Touch targets minimal 44px
- [ ] Color contrast memenuhi WCAG AA (4.5:1 untuk text)
- [ ] Tidak ada informasi yang hanya disampaikan melalui warna
- [ ] Semua images memiliki alt text
- [ ] Form inputs memiliki labels

## Data & Functionality

- [ ] Semua angka berasal dari database (bukan dummy data)
- [ ] Charts menampilkan data real
- [ ] Tidak ada auto-refresh (manual refresh only)
- [ ] Pull-to-refresh berfungsi di mobile
- [ ] Pagination atau infinite scroll berfungsi di tables

## Navigation

- [ ] Active state pada navigation sesuai dengan halaman saat ini
- [ ] Breadcrumb (jika applicable) menampilkan path yang benar
- [ ] Back button berfungsi dengan benar
- [ ] Deep linking berfungsi

---

**Cara menggunakan:**
1. Buka halaman yang akan di-review
2. Centang setiap item yang sudah sesuai
3. Jika ada item yang tidak sesuai, buat issue/task untuk perbaikan
4. Ulangi review setelah perbaikan dilakukan
