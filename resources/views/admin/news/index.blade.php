@extends('layouts.admin')

@section('title', 'Berita')
@section('breadcrumb', 'Berita')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Kelola Berita Kampus</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">
                    Kelola publikasi kabar kampus, prestasi, dan liputan kegiatan UIA.
                </p>
            </div>

            @can('berita.tambah')
                <a href="{{ route('admin.news.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tulis Berita</span>
                </a>
            @endcan
        </div>

        <form method="GET" action="{{ route('admin.news.index') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-4 shadow-card sm:flex-row">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari judul atau kategori berita..." aria-label="Cari berita" class="uia-input flex-1">
            <select name="status" aria-label="Filter status" class="uia-select sm:w-44">
                <option value="">Semua Status</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
            <div class="flex items-center gap-2">
                <button type="submit" class="uia-btn-primary px-4 py-2 text-label-md">Filter</button>
                @if (request()->hasAny(['q', 'status']))
                    <a href="{{ route('admin.news.index') }}" class="uia-btn-outline px-3 py-2 text-label-md">Reset</a>
                @endif
            </div>
        </form>

        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($news->isEmpty())
                <div class="p-6">
                    <x-empty-state title="Belum Ada Berita" description="Belum ada artikel berita yang dapat ditampilkan." />
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Sampul &amp; Judul</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Kategori</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Tanggal Terbit</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Status</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($news as $item)
                                @php
                                    $imgUrl = $item->gambar_sampul
                                        ? (str_starts_with($item->gambar_sampul, 'images/') ? asset($item->gambar_sampul) : asset('storage/' . ltrim($item->gambar_sampul, '/')))
                                        : null;
                                @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($imgUrl)
                                                <img src="{{ $imgUrl }}" alt="{{ $item->judul }}" class="h-12 w-16 shrink-0 rounded-control border border-border object-cover">
                                            @else
                                                <span class="flex h-12 w-16 shrink-0 items-center justify-center rounded-control bg-soft-emerald text-[10px] font-semibold text-primary/60">Foto</span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-on-surface line-clamp-1">{{ $item->judul }}</p>
                                                <p class="text-label-sm text-on-surface-secondary">{{ $item->user?->name ?? 'Humas UIA' }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-badge-status status="kajian" :label="$item->kategori" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-body-sm text-on-surface-secondary tabular-nums">
                                        {{ $item->tanggal_terbit?->locale('id')->translatedFormat('d M Y') ?? '—' }}
                                    </td>
                                    <td class="px-4 py-3.5">
                                        <x-badge-status :status="$item->status" :label="$item->status === 'published' ? 'Published' : 'Draft'" />
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @can('berita.terbitkan')
                                                <form method="POST" action="{{ route('admin.news.toggle-publish', $item) }}" class="inline">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" class="rounded-control border border-border bg-surface-card px-3 py-1.5 font-label text-label-sm text-on-surface-secondary transition-colors hover:border-primary/40 hover:bg-soft-emerald hover:text-primary">
                                                        {{ $item->status === 'published' ? 'Jadikan Draft' : 'Terbitkan' }}
                                                    </button>
                                                </form>
                                            @endcan

                                            @can('update', $item)
                                                <a href="{{ route('admin.news.edit', $item) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald transition-colors hover:bg-primary hover:text-white">
                                                    Ubah
                                                </a>
                                            @endcan

                                            @can('delete', $item)
                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-modal-hapus', {
                                                        action: @js(route('admin.news.destroy', $item)),
                                                        title: 'Hapus Berita',
                                                        message: 'Artikel berita dan gambar sampulnya akan dihapus permanen.',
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

                @if ($news->hasPages())
                    <div class="border-t border-border px-5 py-4">{{ $news->links() }}</div>
                @endif
            @endif
        </div>
    </div>
@endsection
