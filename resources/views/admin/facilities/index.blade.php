@extends('layouts.admin')
@section('title', 'Fasilitas Kampus')
@section('breadcrumb', 'Fasilitas')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Fasilitas Kampus</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola galeri sarana dan prasarana kampus UIA.</p>
            </div>
            <a href="{{ route('admin.facilities.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Fasilitas</a>
        </div>
        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($facilities->isEmpty())
                <div class="p-6"><x-empty-state title="Belum Ada Fasilitas" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Foto &amp; Nama</th>
                                <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($facilities as $f)
                                @php $img = $f->gambar ? (str_starts_with($f->gambar, 'images/') ? asset($f->gambar) : asset('storage/' . ltrim($f->gambar, '/'))) : null; @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5 font-label text-label-md tabular-nums">{{ $f->urutan }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($img)<img src="{{ $img }}" alt="{{ $f->nama }}" class="h-12 w-16 shrink-0 rounded-control border border-border object-cover">@endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-on-surface">{{ $f->nama }}</p>
                                                <p class="text-label-sm text-on-surface-secondary line-clamp-1">{{ $f->deskripsi }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.facilities.toggle-active', $f) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" role="switch" aria-checked="{{ $f->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $f->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $f->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.facilities.edit', $f) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.facilities.destroy', $f)), title: 'Hapus Fasilitas', itemName: @js($f->nama) })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($facilities->hasPages()) <div class="border-t border-border px-5 py-4">{{ $facilities->links() }}</div> @endif
            @endif
        </div>
    </div>
@endsection
