---
name: "POLIBAN Academic Portal Design System"
description: "Modern, authoritative, and clean design system for Politeknik Negeri Banjarmasin (POLIBAN) featuring deep navy, supporting blue, crisp white surfaces, and restrained gold accents."
---

## Overview

The POLIBAN Academic Portal Design System establishes a trustworthy, modern, and structured digital identity for Politeknik Negeri Banjarmasin as a premier vocational higher-education institution. It balances institutional authority with approachable clarity for prospective students, current students, faculty, industry partners, and campus administrators.

The visual language relies on generous whitespace, crisp hairline-ruled matte surfaces, strong typographic hierarchy, and natural-light campus photography. Deep navy anchors institutional headers and primary actions, supporting royal blue guides secondary interactions, and warm gold is reserved sparingly for academic distinctions, badges, and key highlights.

## Colors

The palette pairs an authoritative deep navy primary with supporting academic blue, crisp white and cool light-slate surfaces, and restrained warm gold accents. Light mode is the default presentation across all public portal and admin views.

- **Primary (Biru Tua):** Anchors institutional authority, primary CTAs, and header/footer framing.
- **Secondary (Biru Pendukung):** Supports interactive links, category filters, and secondary actions.
- **Gold Accent (Emas):** Used sparingly for accreditation highlights, active indicators, and institutional distinctions.
- **Functional Status:** Success green, warning amber, and error red are strictly reserved for system states and publication statuses.

```yaml
colors:
  gold: "#C59B27"
  on-gold: "#191C1E"
  gold-soft: "#FFEFD2"
  on-gold-soft: "#3E2E00"
  success: "#15803D"
  on-success: "#FFFFFF"
  success-soft: "#DCFCE7"
  on-success-soft: "#14532D"
  warning: "#B45309"
  on-warning: "#FFFFFF"
  warning-soft: "#FEF3C7"
  on-warning-soft: "#78350F"
  light:
    primary: "#00163C"
    on-primary: "#FFFFFF"
    primary-container: "#0F2B5B"
    on-primary-container: "#D9E2FF"
    secondary: "#295EA8"
    on-secondary: "#FFFFFF"
    secondary-container: "#D6E3FF"
    on-secondary-container: "#002F64"
    tertiary: "#775A00"
    on-tertiary: "#FFFFFF"
    tertiary-container: "#FFEFD2"
    on-tertiary-container: "#3E2E00"
    error: "#BA1A1A"
    on-error: "#FFFFFF"
    error-container: "#FFDAD6"
    on-error-container: "#93000A"
    background: "#F7F9FB"
    on-background: "#191C1E"
    surface: "#F7F9FB"
    surface-dim: "#D8DADC"
    surface-bright: "#FFFFFF"
    surface-container-lowest: "#FFFFFF"
    surface-container-low: "#F2F4F6"
    surface-container: "#ECEEF0"
    surface-container-high: "#E6E8EA"
    surface-container-highest: "#E0E3E5"
    on-surface: "#191C1E"
    surface-variant: "#E1E2ED"
    on-surface-variant: "#44474F"
    outline: "#747780"
    outline-variant: "#C4C6D0"
    inverse-surface: "#0F2B5B"
    inverse-on-surface: "#EFF1F3"
    inverse-primary: "#AFC6FF"
  dark:
    primary: "#AFC6FF"
    on-primary: "#142F5F"
    primary-container: "#0F2B5B"
    on-primary-container: "#D9E2FF"
    secondary: "#AAC7FF"
    on-secondary: "#002F64"
    secondary-container: "#014891"
    on-secondary-container: "#D6E3FF"
    tertiary: "#EEC14B"
    on-tertiary: "#3E2E00"
    tertiary-container: "#3A2A00"
    on-tertiary-container: "#FFEFD2"
    error: "#FFB4AB"
    on-error: "#690005"
    error-container: "#93000A"
    on-error-container: "#FFDAD6"
    background: "#101415"
    on-background: "#E0E3E5"
    surface: "#101415"
    surface-dim: "#101415"
    surface-bright: "#363A3B"
    surface-container-lowest: "#0B0F10"
    surface-container-low: "#191C1E"
    surface-container: "#1D2022"
    surface-container-high: "#272A2C"
    surface-container-highest: "#323537"
    on-surface: "#E0E3E5"
    surface-variant: "#44474F"
    on-surface-variant: "#C4C6D0"
    outline: "#8E909A"
    outline-variant: "#44474F"
    inverse-surface: "#E0E3E5"
    inverse-on-surface: "#2D3133"
    inverse-primary: "#465E90"
```

## Typography

A three-role modern grotesque and monospace system designed for high readability across academic announcements, study program catalogs, and student project portfolios. **Red Hat Text** leads with tightly tracked, authoritative headings; **Instrument Sans** carries body prose with open counters; **Red Hat Mono** provides crisp precision for dates, study program codes, technology tags, and section kickers.

```yaml
typography:
  display-lg:
    fontFamily: "Red Hat Text"
    fontSize: 48px
    fontWeight: 700
    lineHeight: 56px
    letterSpacing: -0.75px
  display-lg-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 30px
    fontWeight: 700
    lineHeight: 36px
    letterSpacing: -0.5px
  display-md:
    fontFamily: "Red Hat Text"
    fontSize: 36px
    fontWeight: 700
    lineHeight: 44px
    letterSpacing: -0.5px
  display-md-mobile:
    fontFamily: "Red Hat Text"
    fontSize: 26px
    fontWeight: 700
    lineHeight: 32px
    letterSpacing: -0.25px
  headline-lg:
    fontFamily: "Red Hat Text"
    fontSize: 32px
    fontWeight: 700
    lineHeight: 40px
    letterSpacing: -0.25px
  headline-md:
    fontFamily: "Red Hat Text"
    fontSize: 24px
    fontWeight: 600
    lineHeight: 32px
    letterSpacing: -0.15px
  headline-sm:
    fontFamily: "Red Hat Text"
    fontSize: 20px
    fontWeight: 600
    lineHeight: 28px
    letterSpacing: 0px
  title-lg:
    fontFamily: "Red Hat Text"
    fontSize: 18px
    fontWeight: 600
    lineHeight: 26px
    letterSpacing: 0px
  title-md:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 600
    lineHeight: 24px
    letterSpacing: 0px
  body-lg:
    fontFamily: "Instrument Sans"
    fontSize: 16px
    fontWeight: 400
    lineHeight: 26px
    letterSpacing: 0px
  body-md:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 400
    lineHeight: 22px
    letterSpacing: 0px
  label-lg:
    fontFamily: "Instrument Sans"
    fontSize: 14px
    fontWeight: 600
    lineHeight: 20px
    letterSpacing: 0.1px
  label-md:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 16px
    letterSpacing: 0.5px
  label-sm:
    fontFamily: "Red Hat Mono"
    fontSize: 12px
    fontWeight: 500
    lineHeight: 14px
    letterSpacing: 0.6px
```

## Layout & Spacing

Desktop views target a `1366px` viewport with a centered `1248px` max-width content container and `12-column` CSS Grid (`24px` gutters). Mobile views target a `360px` viewport with `16px` horizontal page padding and single-column or 2-column compact grids. A strict `4px`/`8px` spacing rhythm separates internal component padding from generous section breaks.

```yaml
spacing:
  gutter-xs: 4px
  gutter-sm: 8px
  gutter-md: 16px
  gutter-lg: 24px
  gutter-xl: 32px
  section: 64px
  section-sm: 40px
  page-margin: 24px
  page-margin-mobile: 16px
```

## Elevation & Depth

Surfaces rely on flat, shadowless matte layering paired with crisp `1px` hairline borders (`outline-variant`) rather than heavy drop shadows. Hierarchy is established by stepping between pure white cards (`surface-container-lowest`), cool slate bands (`surface` / `surface-container-low`), and deep navy institutional bands (`primary-container`).

## Shapes

Corner radii are disciplined and structural: `8px` default for cards and media containers, `6px` for buttons and inputs, and pill (`9999px`) reserved strictly for compact filter chips and status badges.

```yaml
rounded:
  sm: 4px
  DEFAULT: 8px
  md: 8px
  lg: 12px
  xl: 16px
  full: 9999px
```

## Motion & Micro-interaction

Interactions are crisp, restrained, and academic. Hover and focus transitions on links, buttons, and cards resolve within `150ms` using `ease-out`, animating only color, opacity, and subtle border emphasis. Nothing loops or bounces.

```yaml
motion:
  state-change:
    duration: 150ms
    delay: 0ms
    timingFunction: ease-out
  surface-enter:
    duration: 220ms
    delay: 0ms
    timingFunction: cubic-bezier(0.2, 0, 0, 1)
```

## Voice & Content Strategy

- **Tone of voice:** Resmi, informatif, dan lugas (Bahasa Indonesia baku untuk portal perguruan tinggi negeri). Hindari bahasa pemasaran yang berlebihan.
- **Capitalisation:** Title Case untuk judul halaman, navigasi, dan nama program studi; Sentence case untuk paragraf dan deskripsi proyek.
- **Button and action labels:** Gunakan kata kerja yang jelas (`Jelajahi Kampus`, `Lihat Detail`, `Kembali ke Portofolio`, `Simpan Proyek`).
- **Numbers & dates:** Format tanggal Indonesia (`26 Desember 2026`), angka statistik menggunakan `tabular-nums`.
- **Institutional Mark:** Gunakan wordmark resmi `POLIBAN` dan nama lengkap `Politeknik Negeri Banjarmasin` tanpa membuat lambang atau logo tiruan.

## Components

Component implementations live as individual HTML sticker sheet files in
`components/`. Each file contains the canonical, styled HTML components with
`<!-- COMPONENT: name -->` comment markers. Read each file before use.

- **Badge** → `@components/badge.html` — `badge-numeric`, `badge-dot`
- **Button** → `@components/button.html` — `button-primary`, `button-icon`, `button-with-icon`
- **Card** → `@components/card.html` — `card-elevated`, `card-action`, `card-interactive`, `card-interactive-2`
- **Typography** → `@components/typography.html` — `typography-display`, `typography-body`, `typography-label`
