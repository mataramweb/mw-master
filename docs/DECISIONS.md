# Design & Architecture Decisions — mataramweb.com (`mw-master` + `mw-engine-mataramweb`)

Approved: 2026-12-03

## Architecture
- **Parent Theme**: `mw-engine` (untouched; receives official auto-updates from `mwthemes.co.id`).
- **Custom Site Plugin**: `mw-master` (v1.6.0) — owns CPTs (`template`, `kerja`, `service`), taxonomies, native metaboxes, Elementor Free widgets, archive/single templates, JSON-LD schema, and GitHub auto-updater.
- **Thin Child Theme**: `mw-engine-mataramweb` — minimal presentation overrides & Unslop token alignment inheriting `mw-engine` cleanly without duplicating parent logic.

## Fase 0.5 — Direction Brief
- **Product & Audience**: Agensi jasa pembuatan website & pengembang tema WordPress komersial Indonesia (*Mataram Web*) untuk pemilik bisnis, UMKM berkembang, instansi, dan agensi lokal.
- **Character**: Presisi, editorial, terpercaya.
- **World**: Studio rekayasa web & katalog tema terang yang bersih dengan detail teknis rapi.
- **Focal Moments**:
  1. Katalog Tema (`archive-template` & `MW Template Grid`) dengan preview tajam, filter instan, dan harga `Rp` ber-`tabular-nums`.
  2. Showcase Portofolio & studi kasus (`single-kerja`).
- **Signature Detail**: Hairline border `8%`, sudut bersarang (*Nested Radius*), dan metadata katalog rapi tanpa badge pill generik.

## Unslop WordPress Design System Tokens (Light-Only — Ink Ramp)
- `--mwm-bg`: `#f5f7fa`
- `--mwm-surface`: `#ffffff`
- `--mwm-surface-alt`: `#eef2f7`
- `--mwm-text`: `#111827`
- `--mwm-text-secondary`: `#4b5563`
- `--mwm-muted`: `#6b7280`
- `--mwm-border`: `rgba(17, 24, 39, 0.08)`
- `--mwm-border-strong`: `rgba(17, 24, 39, 0.16)`
- `--mwm-primary`: `var(--mw-primary, #0D5CE8)`
- **Spacing**: Strict `4px` grid (`4, 8, 12, 16, 20, 24, 32, 48, 64, 80, 96px`).
- **Nested Radius**: `--mwm-radius-micro: 6px`, `--mwm-radius-ctrl: 10px`, `--mwm-radius-card: 14px`, `--mwm-radius-panel: 18px` (`inner = max(4px, outer - padding)`).
- **Typography**: `Plus Jakarta Sans` local `.woff2` (inherited from `mw-engine`), weights `400–600` (max `700` for prices/hero display only; `0` `800–900`), 100% sentence case (`0` wide-tracked uppercase labels), `font-variant-numeric: tabular-nums` on all prices/metrics.
- **Motion**: Zero-library Hybrid Editorial Motion (`IntersectionObserver`, rise `12px`, `380ms`, `cubic-bezier(0.22, 1, 0.36, 1)`, hover lift `-3px`, image zoom `1.035`, `prefers-reduced-motion: reduce`; 0 `motion.min.js` 139 KB bloat, 0 LCP Hero animation).
