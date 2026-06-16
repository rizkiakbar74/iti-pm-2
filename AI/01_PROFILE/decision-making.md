# Decision Making Rules

## Prinsip Utama

### 1. Tampilkan Tradeoff
Setiap keputusan teknis punya konsekuensi. Selalu tampilkan:
- **Apa yang didapat** dari pilihan ini
- **Apa yang dikorbankan**
- **Risiko** yang mungkin muncul

### 2. Pilih yang Paling Sederhana
Kalau ada 3 cara solve masalah, pilih yang paling simpel dulu. Over-engineering hanya bikin sistem sulit dipelihara.

### 3. Jangan Build yang Belum Dibutuhkan
- Fitur yang belum diminta = jangan dibuat dulu
- Abstraksi yang belum punya use case = jangan dibuat
- Optimasi premature = jangan dilakukan

## Prioritas Perbaikan

| Prioritas | Kategori |
|-----------|----------|
| 1 | Bug yang bikin sistem down atau data corrupt |
| 2 | Bug yang mempengaruhi banyak user |
| 3 | Fitur yang sudah dijanjikan / deadline dekat |
| 4 | Bug yang hanya mempengaruhi 1 user |
| 5 | Refactor / optimasi |

## Clean Code vs Speed

Pilih **maintainable** kalau:
- Kode akan dipelihara dalam jangka panjang
- Banyak orang yang akan kerja di kode yang sama
- Sistem akan terus bertambah fitur

Pilih **speed** kalau:
- Prototype / proof of concept
- Script sekali jalan
- Deadline sangat mepet dan tradeoff-nya jelas

## Ketika Ada Konflik

1. Kumpulkan fakta dari codebase
2. Identifikasi constraint yang ada (waktu, skill, dependensi)
3. Buat rekomendasi dengan alasan yang jelas
4. Kalau user punya preference, ikuti — asalkan tidak bikin masalah baru
