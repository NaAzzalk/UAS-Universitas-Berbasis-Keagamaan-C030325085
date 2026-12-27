@extends('layouts.admin')

@section('title', 'Hero Slider')
@section('breadcrumb', 'Hero Slider')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Hero Slider Beranda</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola slide utama yang tampil di bagian atas beranda portal.</p>
            </div>
            <a href="{{ route('admin.hero-slides.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Slide</a>
        </div>

        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($heroSlides->isEmpty())
                <div class="p-6"><x-empty-state title="Belum Ada Hero Slide" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Gambar &amp; Judul</th>
                                <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($heroSlides as $slide)
                                @php $img = $slide->gambar ? (str_starts_with($slide->gambar, 'images/') ? asset($slide->gambar) : asset('storage/' . ltrim($slide->gambar, '/'))) : null; @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5 font-label text-label-md tabular-nums">{{ $slide->urutan }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($img)<img src="{{ $img }}" alt="{{ $slide->judul }}" class="h-12 w-20 shrink-0 rounded-control border border-border object-cover">@endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-on-surface line-clamp-1">{{ $slide->judul }}</p>
                                                <p class="text-label-sm text-on-surface-secondary line-clamp-1">{{ $slide->eyebrow }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.hero-slides.toggle-active', $slide) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" role="switch" aria-checked="{{ $slide->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $slide->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $slide->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.hero-slides.edit', $slide) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.hero-slides.destroy', $slide)), title: 'Hapus Hero Slide', itemName: @js($slide->judul) })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($heroSlides->hasPages()) <div class="border-t border-border px-5 py-4">{{ $heroSlides->links() }}</div> @endif
            @endif
        </div>
    </div>
@endsection
