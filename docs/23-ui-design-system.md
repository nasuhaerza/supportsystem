# UI Design System
## SPK SDM — UI/UX Refinement

---

## Brand Identity

**Aplikasi**: SPK SDM — Sistem Informasi Pengajuan Kebutuhan SDM  
**Institusi**: Universitas Dian Nusantara (UNDIRA)  
**Arah Visual**: Enterprise HR System dengan identitas biru, hijau, putih

---

## Color Palette

### Primary Blue (UNDIRA Brand)
| Token | Hex | Penggunaan |
|-------|-----|-----------|
| `primary-50` | `#eef5fb` | Background hover ringan |
| `primary-100` | `#d4e6f5` | Background badge info |
| `primary-200` | `#a9cde9` | Border info, ring |
| `primary-500` | `#2878a8` | Link, focus ring |
| `primary-600` | `#1d5f91` | Link hover |
| `primary-700` | `#164b7a` | Button hover |
| `primary-800` | `#123b68` | Sidebar bg, button primary |
| `primary-900` | `#0d2d52` | Button active |

### Accent Green
| Token | Hex | Penggunaan |
|-------|-----|-----------|
| `accent-100` | `#c8ecd5` | Background success ringan |
| `accent-500` | `#2e9959` | Indikator positif |
| `accent-600` | `#25834b` | Badge approved |
| `accent-700` | `#1c6c3c` | Text success |

### Neutral
| Token | Hex | Penggunaan |
|-------|-----|-----------|
| `background` | `#f6f8fb` | Page background |
| `surface` | `#ffffff` | Card background |
| `border` | `#e5eaf0` | Card/table border |
| `text-primary` | `#243447` | Heading, body |
| `text-secondary` | `#66758a` | Subheading, label |
| `text-muted` | `#94a3b8` | Placeholder, timestamp |

### Semantic
| Token | Hex | Status |
|-------|-----|--------|
| Success | `#2e9959` | Approved, aktif |
| Warning | `#f59e0b` | Pending, menunggu |
| Danger | `#dc2626` | Rejected, error |
| Info | `#2878a8` | Informasi, link |
| Orange | `#f97316` | Revision required |

---

## Status Badge Classes

```css
/* Draft */        bg-zinc-100 text-zinc-700 border border-zinc-200
/* Pending */      bg-amber-50 text-amber-700 border border-amber-200
/* Approved */     bg-emerald-50 text-emerald-700 border border-emerald-200
/* Rejected */     bg-red-50 text-red-700 border border-red-200
/* Revision */     bg-orange-50 text-orange-700 border border-orange-200
/* Cancelled */    bg-zinc-100 text-zinc-500 border border-zinc-200
/* Published */    bg-emerald-50 text-emerald-700 border border-emerald-200
/* Closed */       bg-blue-50 text-blue-700 border border-blue-200
/* Info */         bg-[#eaf3f9] text-[#1d5f91] border border-[#a9cde9]
```

Semua badge menggunakan `x-status-badge` component yang menerima enum dengan method `badgeColor()` dan `label()`.

---

## Typography

**Font**: Inter (Google Fonts CDN) → fallback Instrument Sans → system-ui

| Elemen | Size | Weight |
|--------|------|--------|
| Page title | 24px (`text-2xl`) | 700 |
| Section title | 15px (`text-base`) | 600 |
| Body | 14px (`text-sm`) | 400 |
| Supporting | 12px (`text-xs`) | 400–500 |
| Label form | 14px (`text-sm`) | 500 |
| Monospace | 12px (`text-xs font-mono`) | 600 |

---

## Spacing & Layout

- **Page padding**: `px-4 py-6 sm:px-6 lg:px-8`
- **Max width content**: `max-w-7xl`
- **Card radius**: `rounded-xl`
- **Card border**: `border border-[#e5eaf0]`
- **Card shadow**: `shadow-sm` (subtle, non-distracting)
- **Section gap**: `space-y-5` atau `gap-6`

---

## Components

### `x-page-header`
Props: `title`, `description`, `breadcrumbs[]`
Slot default = action buttons

### `x-stat-card`
Props: `icon`, `label`, `value`, `color` (blue/green/amber/red/purple/zinc/orange/indigo), `href`

### `x-status-badge`
Props: `status` (enum), `size` (sm/md)
Auto-resolves color dari `badgeColor()` dan label dari `label()`.

### `x-nav-item`
Props: `icon`, `href`, `active`
Digunakan di sidebar — warna putih dengan active state `bg-white/20`.

### `x-approval-timeline`
Props: `records` (Collection of ApprovalRecord), `request` (ManpowerRequest)
Timeline append-only dengan indikator status berwarna.

### `x-notification-bell`
Menampilkan count unread notifications dari database channel.

---

## Sidebar

- Background: `#123b68` (UNDIRA blue)
- Text: `text-white/70`, active: `text-white`
- Active item: `bg-white/20`
- Section headers: `text-white/40` uppercase 10px
- Bottom: profile dropdown dengan user info
- Collapses ke drawer di mobile

---

## Table Design

```html
<div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-[#f6f8fb]">
                <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">
                    Header
                </th>
            </tr>
        </thead>
        <tbody class="divide-y divide-[#f6f8fb]">
            <tr class="hover:bg-[#f6f8fb] transition-colors">
                <td class="px-4 py-3">Content</td>
            </tr>
        </tbody>
    </table>
</div>
```

---

## Form Design

- Label: `text-sm font-medium text-[#243447]` di atas input
- Input: Flux UI native dengan `border-[#e5eaf0]`
- Focus ring: `ring-2 ring-[#2878a8] ring-offset-2`
- Helper text: `text-xs text-[#94a3b8]`
- Error: `text-xs text-red-600`
- Sections: Dibagi card per kelompok field dengan nomor urut

---

## Button Variants

| Variant | Tampilan |
|---------|----------|
| Primary | `bg-[#123b68] text-white hover:bg-[#164b7a]` |
| Ghost/Secondary | Flux default ghost |
| Danger | `bg-red-600 text-white` |
| Link | `text-[#2878a8] hover:text-[#1d5f91]` |

Semua tombol gunakan `wire:loading.attr="disabled"` untuk loading state.

---

## Modal Design

- Max width: `max-w-sm` (konfirmasi), `max-w-md` (form sederhana), `max-w-lg` (form panjang)
- Padding: `p-1` di dalam Flux modal slot
- Selalu ada: Judul, deskripsi, tombol Batal, tombol Aksi
- Loading state pada tombol aksi

---

## Empty State Pattern

```html
<div class="px-4 py-16 text-center">
    <flux:icon name="[icon]" class="size-10 text-[#e5eaf0] mx-auto mb-3" />
    <p class="text-sm text-[#94a3b8]">Pesan kosong.</p>
    <a href="..." class="mt-2 text-xs font-medium text-[#2878a8]">Aksi →</a>
</div>
```
