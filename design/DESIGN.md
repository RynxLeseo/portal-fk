---
name: "Portal Resmi FK UJANG"
description: "Sistem desain resmi, modern, bersih, dan bernuansa medis untuk Portal Resmi Fakultas Kedokteran Universitas Jagat Nusantara Gerhana (UJANG)."
---

## Overview

Sistem desain ini dirancang untuk **Portal Resmi Fakultas Kedokteran UJANG** (Universitas Jagat Nusantara Gerhana). Antarmuka memadukan wibawa akademik kedokteran dengan pendekatan formal, modern, bersih, minimalis, dan akademis.

Target pengguna mencakup calon mahasiswa, mahasiswa kedokteran, dosen, praktisi kesehatan peserta webinar, serta administrator fakultas. Gaya visual mengusung latar **White (`#FFFFFF`)** yang lapang tanpa gradasi maupun bayangan tebal, warna utama **Crimson Red (`#9F1239`)** sebagai identitas institusi, **Cream (`#F5EBDD`)** sebagai warna sekunder hangat untuk penanda dan kontainer, serta **Charcoal (`#292929`)** dan **Gray (`#737373`)** untuk hierarki tipografi yang tegas.

## Colors

Palet warna menggunakan skema terang yang bersih dan minimalis. Warna utama **Crimson Red (`#9F1239`)** dipadukan dengan sekunder **Cream (`#F5EBDD`)**, permukaan **White (`#FFFFFF`)**, teks utama **Charcoal (`#292929`)**, dan teks sekunder **Gray (`#737373`)** khusus di atas latar putih.

- **Primary — Crimson Red (`#9F1239`):** Mewakili marwah akademik, ketegasan ilmiah, dan identitas Fakultas Kedokteran UJANG. Digunakan pada tombol utama, header atas, footer, sidebar admin, serta aksen teks penting di atas latar putih atau krem.
- **Secondary — Cream (`#F5EBDD`):** Memberikan kehangatan editorial yang lembut pada badge kategori, permukaan kontainer sekunder, dan penanda aktif pada latar gelap.
- **Neutral — White (`#FFFFFF`), Charcoal (`#292929`), Gray (`#737373`):** Latar putih bersih sebagai kanvas utama, Charcoal untuk teks utama dan judul, serta Gray khusus untuk teks pendukung di atas latar putih agar tetap memenuhi standar kontras WCAG AA.

```yaml
colors:
  crimson-red: "#9F1239"
  cream: "#F5EBDD"
  charcoal: "#292929"
  gray: "#737373"
  accent: "#9F1239"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-container: "#DCFCE7"
  on-success-container: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-container: "#FEF3C7"
  on-warning-container: "#78350F"
  light:
    primary: "#9F1239"
    on-primary: "#FFFFFF"
    primary-container: "#881337"
    on-primary-container: "#FFE4E6"
    secondary: "#F5EBDD"
    on-secondary: "#292929"
    secondary-container: "#F5EBDD"
    on-secondary-container: "#9F1239"
    tertiary: "#292929"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#F5EBDD"
    on-tertiary-container: "#292929"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#FFFFFF"
    on-background: "#292929"
    surface: "#FFFFFF"
    surface-dim: "#E5E5E5"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#FAF7F2"
    surface-container: "#F5EBDD"
    surface-container-high: "#EDE0CE"
    surface-container-highest: "#E5D5BF"
    on-surface: "#292929"
    surface-variant: "#F5EBDD"
    on-surface-variant: "#525252"
    outline: "#737373"
    outline-variant: "#E5E5E5"
    inverse-surface: "#292929"
    inverse-on-surface: "#FFFFFF"
    inverse-primary: "#FDA4AF"
  dark:
    primary: "#FDA4AF"
    on-primary: "#4C0519"
    primary-container: "#881337"
    on-primary-container: "#FFE4E6"
    secondary: "#F5EBDD"
    on-secondary: "#292929"
    secondary-container: "#4C0519"
    on-secondary-container: "#F5EBDD"
    tertiary: "#E5E5E5"
    on-tertiary: "#292929"
    tertiary-container: "#3F3F46"
    on-tertiary-container: "#F5EBDD"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#171717"
    on-background: "#F5F5F5"
    surface: "#171717"
    surface-dim: "#171717"
    surface-bright: "#292929"
    surface-container-lowest: "#121212"
    surface-container-low: "#1F1F1F"
    surface-container: "#292929"
    surface-container-high: "#333333"
    surface-container-highest: "#404040"
    on-surface: "#F5F5F5"
    surface-variant: "#333333"
    on-surface-variant: "#D4D4D4"
    outline: "#A3A3A3"
    outline-variant: "#404040"
    inverse-surface: "#F5F5F5"
    inverse-on-surface: "#292929"
    inverse-primary: "#9F1239"
```

## Typography

Tipografi menggunakan **Plus Jakarta Sans** secara menyeluruh untuk judul, teks isi, label antarmuka, dan navigasi agar tercipta kesatuan visual yang formal, bersih, minimalis, dan modern.

```yaml
typography:
  display-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 44px
    fontWeight: 700
    lineHeight: 52px
    letterSpacing: -0.5px
  display-lg-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 38px
    letterSpacing: -0.25px
  display-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.25px
  display-md-mobile:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 34px
    letterSpacing: 0px
  headline-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 28px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.2px
  headline-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 22px
    fontWeight: 600
    lineHeight: 30px
    letterSpacing: 0px
  headline-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  body-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 13px
    fontWeight: 400
    lineHeight: 20px
    letterSpacing: 0.1px
  label-lg:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.2px
  label-sm:
    fontFamily: "Plus Jakarta Sans"
    fontSize: 12px
    fontWeight: 600
    lineHeight: 16px
    letterSpacing: 0.3px
  mono-md:
    fontFamily: "Red Hat Mono"
    fontSize: 13px
    fontWeight: 500
    lineHeight: 20px
    letterSpacing: 0px
```

## Layout & Spacing

Portal publik menggunakan **Fixed-Max-Width Grid** 12 kolom dengan lebar maksimal `1280px` dan margin horizontal `32px` pada desktop. Halaman admin menggunakan tata letak **Sidebar Persisten** (`260px`) di sisi kiri dan area konten utama yang fleksibel di sisi kanan. Skala spasi berbasis kelipatan `4px` / `8px` menjaga ritme visual tetap rapi dan konsisten di seluruh halaman.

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

Hierarki visual dibangun melalui **Tonal Layers** dan **Low-Contrast Outlines** (`outline-variant`), bukan bayangan tebal. Kartu berada pada permukaan `surface-container-lowest` (`#FFFFFF`) di atas latar `surface` (`#F7F9FB`) dengan garis tepi tipis `1px` untuk ketegasan klinis. Elemen interaktif seperti dropdown atau modal menggunakan bayangan halus bernuansa biru tua (`rgba(0, 37, 71, 0.08)`).

## Shapes

Sudut membulat yang terukur memberikan kesan modern dan ramah tanpa mengurangi keseriusan institusi medis. Tombol, input formulir, dan sel kalender menggunakan radius `8px` (`DEFAULT`), sedangkan kartu webinar, berita, dan panel admin menggunakan radius `12px` (`md`). Badge status dan chip kategori menggunakan `9999px` (`full`).

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 12px
  lg: 16px
  xl: 24px
  full: 9999px
```

## Motion & Micro-interaction

Animasi bersifat tenang, cepat, dan fungsional. Umpan balik hover tombol, tautan navigasi, dan baris tabel berlangsung cepat (`120ms`), sedangkan perpindahan slide hero dan kemunculan panel menggunakan kurva deselerasi halus (`240ms`). Seluruh transisi menghormati `prefers-reduced-motion` dan hanya menganimasikan `transform`, `opacity`, dan warna.

```yaml
motion:
  state-change:
    duration: 120ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 240ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
  surface-exit:
    duration: 160ms
    delay: 0ms
    timingFunction: cubic-bezier(0.3, 0, 1, 1)
```

## Voice & Content Strategy

- **Nada Bahasa:** Resmi, informatif, empatik, dan berbahasa Indonesia baku sesuai EYD V (misalnya menggunakan kata *Daftar Sekarang*, *Simpan Perubahan*, *Lihat Detail*, bukan *Submit* atau *OK*).
- **Kapitalisasi:** *Sentence case* untuk paragraf dan deskripsi, *Title Case* untuk nama program studi, judul webinar, dan label navigasi utama.
- **Format Angka & Tanggal:** Format tanggal Indonesia lengkap (`25 Desember 2026`), waktu WIB (`09.00–12.00 WIB`), serta angka kuota dan statistik menggunakan `tabular-nums`.
- **Status Kosong & Kesalahan:** Pesan jelas disertai langkah selanjutnya (misalnya *"Belum ada webinar terjadwal pada bulan ini. Silakan pilih bulan lain atau lihat arsip webinar."*).

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Input Field** → `@components/input-field.html` — `input-field-text`, `input-field-icon`
- **Table** → `@components/table.html` — `table-standard`, `table-interactive`, `table-selectable`
