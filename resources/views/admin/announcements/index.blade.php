@extends('layouts.admin')

@section('title', 'Pengumuman')
@section('breadcrumb', 'Pengumuman')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Kelola Pengumuman Resmi</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">
                    Kelola pengumuman, masa berlaku, dan lampiran berkas PDF/DOC.
                </p>
            </div>

            @can('pengumuman.tambah')
                <a href="{{ route('admin.announcements.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Pengumuman</span>
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.announcements.index') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-4 shadow-card sm:flex-row">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau isi pengumuman..." aria-label="Cari pengumuman" class="uia-input flex-1">
            <select name="status" aria-label="Filter status" class="uia-select sm:w-44">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="uia-btn-primary px-4 py-2 text-label-md">Filter</button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.announcements.index') }}" class="uia-btn-outline px-3 py-2 text-label-md">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($announcements->isEmpty())
                <div class="p-6">
                    <x-empty-state title="Belum Ada Pengumuman" description="Belum ada data pengumuman yang sesuai dengan filter." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Judul Pengumuman</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Lampiran</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Masa Berlaku</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Status</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($announcements as $item)
                                @php
                                    $fileUrl = $item->lampiran
                                        ? (str_starts_with($item->lampiran, 'dokumen/') ? asset($item->lampiran) : asset('storage/' . ltrim($item->lampiran, '/')))
                                        : null;
                                @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5">
                                        <p class="font-label text-label-lg text-on-surface line-clamp-1">{{ $item->judul }}</p>
                                        <p class="text-label-sm text-on-surface-secondary">{{ $item->user?->name ?? 'Humas UIA' }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5">
                                        @if ($fileUrl)
                                            <a href="{{ $fileUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 rounded-full border border-danger/25 bg-rose-50 px-2.5 py-0.5 font-label text-label-sm text-danger hover:bg-danger hover:text-white">
                                                Unduh Berkas
                                            </a>
                                        @else
                                            <span class="text-label-sm text-on-surface-secondary">—</span>
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-body-sm text-on-surface-secondary tabular-nums">
                                        <p>{{ $item->tanggal_terbit?->locale('id')->translatedFormat('d M Y') }}</p>
                                        <p class="text-label-sm">s.d. {{ $item->tanggal_berakhir?->locale('id')->translatedFormat('d M Y') ?? 'Tanpa batas' }}</p>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-badge-status :status="$item->status" :label="$item->status === 'published' ? 'Published' : 'Draft'" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @can('pengumuman.terbitkan')
                                                <form method="POST" action="{{ route('admin.announcements.toggle-publish', $item) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded-control border border-border bg-surface-card px-3 py-1.5 font-label text-label-sm text-on-surface-secondary transition-colors hover:border-primary/40 hover:bg-soft-emerald hover:text-primary">
                                                        {{ $item->status === 'published' ? 'Jadikan Draft' : 'Terbitkan' }}
                                                    </button>
                                                </form>
                                            @endcan

                                            @can('update', $item)
                                                <a href="{{ route('admin.announcements.edit', $item) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald transition-colors hover:bg-primary hover:text-white">
                                                    Ubah
                                                </a>
                                            @endcan

                                            @can('delete', $item)
                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-modal-hapus', {
                                                        action: @js(route('admin.announcements.destroy', $item)),
                                                        title: 'Hapus Pengumuman',
                                                        message: 'Pengumuman beserta berkas lampiran akan dihapus permanen.',
                                                        itemName: @js($item->judul),
                                                    })"
                                                    class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white transition-opacity hover:opacity-90"
                                                >
                                                    Hapus
                                                </button>
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($announcements->hasPages())
                    <div class="border-t border-border px-5 py-4">{{ $announcements->links() }}</div>
                @endif
            @endif
        </div>
    </div>
@endsection
