@extends('layouts.admin')
@section('title', 'Program Studi')
@section('breadcrumb', 'Program Studi')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Program Studi</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola daftar program studi, jenjang, akreditasi, dan ketua program studi.</p>
            </div>
            <a href="{{ route('admin.study-programs.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Prodi</a>
        </div>
        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($studyPrograms->isEmpty())
                <div class="p-6"><x-empty-state title="Belum Ada Program Studi" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[780px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Program Studi</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Jenjang</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Akreditasi</th>
                                <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($studyPrograms as $p)
                                @php $img = $p->gambar ? (str_starts_with($p->gambar, 'images/') ? asset($p->gambar) : asset('storage/' . ltrim($p->gambar, '/'))) : null; @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5 font-label text-label-md tabular-nums">{{ $p->urutan }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($img)<img src="{{ $img }}" alt="{{ $p->nama }}" class="h-11 w-16 shrink-0 rounded-control border border-border object-cover">@endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-on-surface">{{ $p->nama }}</p>
                                                <p class="text-label-sm text-on-surface-secondary">{{ $p->nama_ketua_prodi ?? $p->fakultas }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5"><x-badge-status :status="$p->jenjang" :label="$p->jenjang" /></td>
                                    <td class="px-4 py-3.5"><x-badge-status :status="$p->akreditasi" :label="$p->akreditasi ?? '—'" /></td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.study-programs.toggle-active', $p) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" role="switch" aria-checked="{{ $p->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $p->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $p->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.study-programs.edit', $p) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.study-programs.destroy', $p)), title: 'Hapus Program Studi', itemName: @js($p->nama) })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($studyPrograms->hasPages()) <div class="border-t border-border px-5 py-4">{{ $studyPrograms->links() }}</div> @endif
            @endif
        </div>
    </div>
@endsection
