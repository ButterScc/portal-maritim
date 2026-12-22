---
name: "Samudra Nusantara — Universitas Maritim Nusantara"
description: "Sistem desain modern, terang, dan ramah bertema laut dan pelayaran untuk portal Universitas Maritim Nusantara."
---

## Overview

Samudra Nusantara adalah sistem desain untuk portal web dan dasbor admin **Universitas Maritim Nusantara**. Antarmuka ini dirancang agar terasa segar, terbuka, ramah, dan terpercaya—menggambarkan semangat kelautan dan pelayaran modern bagi calon taruna, mahasiswa aktif, dosen, dan pengelola kampus.

Gaya visual memadukan **Corporate / Modern** yang bersih dengan sentuhan **organik maritim**: latar belakang putih kebiruan yang lapang, sudut kartu yang sangat membulat, bayangan lembut berwarna teal, ikon garis sederhana, serta pemisah antar bagian berbentuk gelombang laut. Sistem ini secara tegas menghindari warna marun, tipografi serif klasik, maupun tata letak formal yang padat.

## Colors

Palet warna berpusat pada **Teal Laut (`#0F766E`)** sebagai warna utama yang memancarkan ketenangan samudra dan profesionalisme maritim, dipadukan dengan **Teal Tua (`#0B3B37`)** untuk teks judul utama dan latar footer, serta **Oranye Koral (`#F97316`)** sebagai aksen energik untuk tombol ajakan bertindak (CTA) dan label penting. Latar belakang menggunakan putih kebiruan muda (`#F3FAFD`) agar konten terasa ringan dan mudah dipindai.

- **Primary (`#0F766E`):** Warna identitas utama untuk elemen navigasi aktif, tautan, dan aksi sekunder.
- **Heading & Footer (`#0B3B37`):** Teal tua berkonstanta tinggi untuk judul bagian, nama institusi, dan footer halaman.
- **Coral Accent (`#F97316`):** Warna pelampung penyelamat dan suar laut; digunakan untuk tombol CTA utama, lencana status mendesak, dan sorotan penting dengan teks gelap berkonstanta tinggi (`#0B2422`).
- **Status Pelayaran:** Hijau zamrud untuk status *Berlayar / Tersedia*, amber untuk *Bersiap / Segera*, dan merah karang untuk *Ditunda / Ditutup*.

```yaml
colors:
  sea-teal: "#0F766E"
  dark-teal: "#0B3B37"
  coral: "#F97316"
  on-coral: "#0B2422"
  coral-soft: "#FFEDE6"
  on-coral-soft: "#783200"
  sea-soft: "#E0F2F0"
  on-sea-soft: "#003733"
  success: "#0D9488"
  on-success: "#1D1D1D"
  success-container: "#CCFBF1"
  on-success-container: "#134E4A"
  warning: "#D97706"
  on-warning: "#2A2A2A"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#0F766E"
    on-primary: "#FFFFFF"
    primary-container: "#CCFBF1"
    on-primary-container: "#0B3B37"
    secondary: "#115E59"
    on-secondary: "#FFFFFF"
    secondary-container: "#E0F2F0"
    on-secondary-container: "#0B3B37"
    tertiary: "#C2410C"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFEDE6"
    on-tertiary-container: "#783200"
    error: "#DC2626"
    on-error: "#FFFFFF"
    error-container: "#FEE2E2"
    on-error-container: "#7F1D1D"
    background: "#F3FAFD"
    on-background: "#0B3B37"
    surface: "#F3FAFD"
    surface-dim: "#E2EEF4"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#EDF6FA"
    surface-container: "#E4F0F5"
    surface-container-high: "#DCEAF0"
    surface-container-highest: "#D2E3EB"
    on-surface: "#0B3B37"
    on-surface-variant: "#3B5956"
    outline: "#64827F"
    outline-variant: "#C7DCE3"
    inverse-surface: "#0B3B37"
    inverse-on-surface: "#F3FAFD"
```

## Typography

Seluruh antarmuka menggunakan keluarga huruf sans-serif geometris yang tegas dan ramah: **Plus Jakarta Sans** untuk judul, badan teks, dan label navigasi, serta **Spline Sans Mono** untuk kode kapal latih, tanggal tabel, dan angka statistik (`tabular-nums`). Tidak ada penggunaan huruf serif klasik di seluruh sistem.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 48px
    fontWeight: 800
    lineHeight: 56px
    letterSpacing: -0.025em
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 32px
    fontWeight: 800
    lineHeight: 38px
    letterSpacing: -0.02em
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.02em
  headline-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: -0.015em
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.015em
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 700
    lineHeight: 30px
    letterSpacing: -0.01em
  title-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0em
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0em
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0em
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0em
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0em
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.01em
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.02em
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.03em
  mono-md:
    fontFamily: "Spline Sans Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0em
```

## Layout & Spacing

Tata letak menggunakan **Fixed-Max-Width Grid** (`max-w-7xl` / `1280px`) dengan 12 kolom pada desktop dan margin samping yang lapang agar setiap bagian terasa lega. Skala spasi berbasis kelipatan `4px` dan `8px`.

- **Portal Publik:** Menggunakan navbar kapsul melayang di bagian atas (`top-4`, terpusat), bagian hero terbagi dua kolom, serta pemisah gelombang SVG di antara bagian-bagian utama.
- **Dasbor Admin:** Menggunakan tata letak sidebar terang di sisi kiri (`w-64`) dan area konten utama yang lapang di sisi kanan dengan kartu ringkasan dan tabel data yang rapi.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  page-margin: 32px
```

## Elevation & Depth

Hierarki visual dibangun melalui **Tonal Layers** dan **Ambient Shadows** yang lembut:
- Permukaan dasar halaman menggunakan `surface` (`#F3FAFD`), sementara kartu konten menggunakan `surface-container-lowest` (`#FFFFFF`) agar menonjol secara alami tanpa garis batas yang keras.
- Bayangan kartu bersifat menyebar lembut dengan warna dasar teal gelap beropasitas rendah (`shadow-sm` hingga `shadow-lg` bertint teal), menghindari garis tepi tebal atau bayangan hitam pekat.
- Navbar melayang menggunakan permukaan putih bersih dengan bayangan lembut dan garis tepi tipis `outline-variant`.

## Shapes

Bahasa bentuk menekankan keramahan dan kelancaran arus laut melalui sudut yang **sangat membulat**:
- Tombol, lencana statistik, dan navbar melayang menggunakan bentuk kapsul penuh (`full: 9999px`).
- Kartu berita, kartu pelatihan, tiket jadwal kapal latih, dan bingkai foto hero menggunakan sudut besar (`xl: 24px` hingga `2xl: 32px`).
- Input formulir dan baris tabel menggunakan sudut lembut (`md: 12px` hingga `lg: 16px`).

```yaml
rounded:
  sm: 8px
  DEFAULT: 12px
  md: 16px
  lg: 20px
  xl: 24px
  2xl: 32px
  full: 9999px
```

## Motion & Micro-interaction

Gerakan antarmuka terasa luwes dan tenang seperti ayunan ombak yang terkendali. Umpan balik tombol dan kartu berlangsung cepat, sementara transisi slide hero dan kemunculan panel berjalan halus tanpa jeda berlebih.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 280ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 180ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Suara:** Ramah, jelas, optimis, dan berwibawa secara akademik tanpa kaku. Contoh: *"Jelajahi Program Studi"*, *"Lihat Jadwal Berlayar"*, bukan *"Klik di sini untuk informasi lebih lanjut"*.
- **Bahasa:** Seluruh konten, navigasi, label status, formulir, dan data contoh ditulis dalam **Bahasa Indonesia** yang baku namun komunikatif.
- **Kapitalisasi:** Menggunakan *Title Case* untuk judul bagian dan nama program studi, serta *Sentence case* untuk paragraf dan deskripsi kartu.
- **Format Data:** Tanggal menggunakan format Indonesia (`24 Des 2026`), kode kapal menggunakan format resmi (`KM Nusantara Jaya`, `KRI Latih Samudra`), dan seluruh angka tabel menggunakan `tabular-nums`.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
