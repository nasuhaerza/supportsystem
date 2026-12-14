# UI Component Guidelines
## SPK SDM — UI/UX Refinement

---

## Komponen Baru yang Dibuat

### `/resources/views/components/`

| Komponen | File | Fungsi |
|----------|------|--------|
| Nav Item | `nav-item.blade.php` | Item navigasi sidebar UNDIRA blue |
| Page Header | `page-header.blade.php` | Judul halaman + breadcrumb + action slot |
| Stat Card | `stat-card.blade.php` | Kartu statistik dengan ikon + nilai + label |
| Status Badge | `status-badge.blade.php` | Badge status dengan warna semantik per enum |
| Approval Timeline | `approval-timeline.blade.php` | Timeline append-only riwayat approval |
| Notification Bell | `notification-bell.blade.php` | Ikon notifikasi dengan badge count |
| App Logo Icon | `app-logo-icon.blade.php` | SVG ikon aplikasi SPK SDM |
| App Logo | `app-logo.blade.php` | Logo sidebar + standalone |

---

## Cara Menggunakan Komponen

### `x-page-header`
```blade
<x-page-header
    title="Judul Halaman"
    description="Deskripsi singkat."
    :breadcrumbs="[
        ['label' => 'Parent', 'href' => route('parent.index')],
        ['label' => 'Current Page'],
    ]"
>
    {{-- Action buttons in default slot --}}
    <flux:button variant="primary">Aksi</flux:button>
</x-page-header>
```

### `x-stat-card`
```blade
<x-stat-card
    icon="users"
    value="42"
    label="Total Pengguna"
    color="blue"
    :href="route('admin.users')"
/>
```
Colors: `blue`, `green`, `amber`, `red`, `purple`, `zinc`, `orange`, `indigo`

### `x-status-badge`
```blade
<x-status-badge :status="$request->status" />
<x-status-badge :status="$request->status" size="md" />
```
Enum harus punya method `badgeColor()` dan `label()`.

### `x-approval-timeline`
```blade
<x-approval-timeline
    :records="$request->approvalRecords"
    :request="$request"
/>
```

---

## Panduan Konsistensi

### Tabel
Selalu gunakan struktur:
```blade
<div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="border-b border-[#f6f8fb]">
                <th class="px-4 py-3 text-left text-xs font-semibold text-[#66758a] uppercase tracking-wider bg-[#f6f8fb]">
```

### Form Sections
Setiap section form dibungkus:
```blade
<div class="rounded-xl border border-[#e5eaf0] bg-white shadow-sm p-5">
    <h3 class="text-sm font-semibold text-[#243447] mb-4 flex items-center gap-2">
        <span class="flex size-6 items-center justify-center rounded-full bg-[#eaf3f9] text-[#2878a8] text-xs font-bold">1</span>
        Nama Section
    </h3>
    <!-- fields -->
</div>
```

### Action Buttons di Row Tabel
```blade
<button wire:click="action"
    class="rounded-lg p-1.5 text-[#66758a] hover:bg-[#eaf3f9] hover:text-[#2878a8] transition-colors">
    <flux:icon name="pencil" class="size-4" />
</button>
```

### Empty State
```blade
<div class="px-4 py-16 text-center">
    <flux:icon name="[icon]" class="size-10 text-[#e5eaf0] mx-auto mb-3" />
    <p class="text-sm text-[#94a3b8]">Pesan.</p>
</div>
```

### Delete/Confirm Modal
```blade
<div class="flex items-center gap-3 mb-4">
    <div class="flex size-10 items-center justify-center rounded-full bg-red-100">
        <flux:icon name="trash" class="size-5 text-red-600" />
    </div>
    <div>
        <h3 class="text-sm font-semibold text-[#243447]">Judul Konfirmasi?</h3>
        <p class="text-xs text-[#66758a]">Deskripsi akibat.</p>
    </div>
</div>
```

---

## Flux UI API yang Digunakan

Komponen Flux yang aktif digunakan (jangan diganti):
- `flux:sidebar`, `flux:sidebar.nav`, `flux:sidebar.item`
- `flux:button` (dengan `variant="primary|ghost|danger|subtle"`)
- `flux:input`, `flux:select`, `flux:textarea`, `flux:checkbox`
- `flux:modal` (slot langsung, bukan `flux:modal.header/body/footer`)
- `flux:dropdown`, `flux:menu`, `flux:menu.item`
- `flux:icon`, `flux:badge`, `flux:avatar`
- `flux:toast.group`, `flux:toast`
- `flux:heading`, `flux:subheading`, `flux:text`, `flux:link`

**Penting**: Flux v2 tidak mendukung `flux:modal.header`, `flux:modal.body`, `flux:modal.footer`.
Gunakan struktur `<div class="p-1">` langsung di dalam `flux:modal`.

---

## Light Mode

Semua layout menggunakan light mode default.
`html` class tidak lagi `dark` secara default.
Dark mode tersedia melalui `.dark` class jika diaktifkan user (Flux appearance).

---

## Responsive Breakpoints

| Breakpoint | Width | Behavior |
|-----------|-------|----------|
| Mobile | <640px | Single column, sidebar drawer |
| Tablet | 640–1024px | 2-column grid |
| Desktop | >1024px | Full sidebar + multi-column |
| Wide | >1280px | Max-w-7xl content |
