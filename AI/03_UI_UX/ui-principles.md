# UI Principles — ITI Project Manager

## Warna (Color Palette)

- **Navy (Primary Dark):** `#071b38` — digunakan untuk header, sidebar, background gelap
- **Orange (Primary Accent):** `#f15a24` — digunakan untuk CTA, active state, highlight
- Konsisten di semua halaman, tidak ada warna custom di luar palette

## Spacing & Border Radius

- **Cards:** `border-radius: 16px`
- **Buttons:** `border-radius: 8px`
- **Gap antar element:** `12px–16px`
- **Padding cards:** `14px–20px` tergantung konteks
- Gunakan sistem spacing Tailwind: `gap-3` (12px), `gap-4` (16px), `p-3.5` (14px), `p-5` (20px)

## Hierarchy (Typography Scale)

| Elemen | Ukuran | Warna | Font Weight |
|--------|--------|-------|-------------|
| Judul (H1) | 25–30px | Black | 700–900 |
| Sub-judul (H2/H3) | 14px | Gray | 600–700 |
| Body text | 13px | Dark gray | 400 |
| Caption/label | 12px | Gray | 400–500 |

## Accessibility

- **Touch target minimum:** 44px × 44px untuk semua interactive elements
- **Color contrast:** Memenuhi WCAG AA (4.5:1 untuk text, 3:1 untuk large text)
- Hindari warna tunggal sebagai penunjuk status — selalu tambahkan icon atau label

## Typography

- **Font family:** `Inter, system-ui, sans-serif`
- **Headings:** `font-weight: 700–900`
- **Body:** `font-weight: 400`
- Pastikan line-height cukup untuk keterbacaan (1.5–1.6 untuk body)

## Icons

- Gunakan **SVG inline** dengan `stroke-width: 1.8`
- Konsisten style: outline, bukan filled
- Ukuran default: 20–24px

## Shadows

- **Cards:** `0 5px 18px rgba(15,23,42,0.055)`
- **Bottom navigation (mobile):** `0 -4px 16px rgba(15,23,42,0.08)`
- Jangan gunakan shadow berlebihan, cukup untuk depth yang halus

## Cards

- **Background:** White (`#ffffff`)
- **Border:** `1px solid #e8edf3`
- **Border-radius:** `16px`
- **Shadow:** `0 5px 18px rgba(15,23,42,0.055)`
- Konsisten di semua komponen card di seluruh aplikasi
