@props([
    'status' => null,
    'label' => null,
    'variant' => 'pill',
])

@php
    $text = $label ?? $status ?? '';
    $key = strtolower(trim((string) ($status ?? $label ?? '')));

    $dotColor = match ($key) {
        'agenda kajian', 'kajian' => 'bg-primary',
        'jadwal kegiatan', 'seminar' => 'bg-accent',
        'kegiatan kampus' => 'bg-teal-badge',
        'berlangsung' => 'bg-accent',
        'akan datang', 'published', 'aktif' => 'bg-primary',
        'selesai', 'draft', 'nonaktif' => 'bg-slate-400',
        'danger', 'ditolak' => 'bg-danger',
        default => 'bg-primary',
    };

    $pillClasses = match ($key) {
        'akan datang', 'published', 'aktif', 'kajian', 'agenda kajian', 'editor' => 'bg-soft-emerald text-on-soft-emerald border-primary/15',
        'berlangsung', 'unggul', 'super admin', 'super_admin', 'baru' => 'bg-accent text-on-accent border-accent',
        'seminar', 'jadwal kegiatan' => 'bg-soft-gold text-on-soft-gold border-accent/40',
        'kegiatan kampus' => 'bg-teal-badge text-on-teal-badge border-teal-badge',
        'baik sekali', 'baik', 's1', 's2', 's1/s2', 'd3', 'd4' => 'bg-soft-emerald/70 text-primary border-primary/20',
        'selesai', 'draft', 'nonaktif' => 'bg-slate-100 text-on-surface-secondary border-border',
        'ditolak', 'hapus', 'error', 'danger' => 'bg-rose-50 text-danger border-danger/25',
        default => 'bg-soft-emerald text-on-soft-emerald border-primary/15',
    };
@endphp

@if ($variant === 'dot')
    <span
        role="status"
        aria-label="{{ $text }}"
        {{ $attributes->merge(['class' => "inline-block h-2 w-2 shrink-0 rounded-full {$dotColor}"]) }}
    ></span>
@else
    <span
        {{ $attributes->merge(['class' => "inline-flex items-center justify-center whitespace-nowrap rounded-full border px-2.5 py-0.5 font-label text-label-sm tabular-nums {$pillClasses}"]) }}
    >
        {{ $text }}
    </span>
@endif
