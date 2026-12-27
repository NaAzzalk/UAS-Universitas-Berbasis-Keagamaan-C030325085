@extends('layouts.admin')
@section('title', 'Tautan Sistem')
@section('breadcrumb', 'Tautan Sistem')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Tautan Sistem Informasi</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola tautan cepat yang tampil pada footer portal publik.</p>
            </div>
            <a href="{{ route('admin.system-links.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Tautan</a>
        </div>
        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($systemLinks->isEmpty())
                <div class="p-6"><x-empty-state title="Belum Ada Tautan Sistem" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[640px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Nama Tautan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">URL</th>
                                <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($systemLinks as $link)
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5 font-label text-label-md tabular-nums">{{ $link->urutan }}</td>
                                    <td class="px-4 py-3.5 font-label text-label-lg text-on-surface">{{ $link->nama }}</td>
                                    <td class="px-4 py-3.5 text-body-sm text-primary">{{ $link->url }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.system-links.toggle-active', $link) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" role="switch" aria-checked="{{ $link->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $link->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $link->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.system-links.edit', $link) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.system-links.destroy', $link)), title: 'Hapus Tautan Sistem', itemName: @js($link->nama) })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($systemLinks->hasPages()) <div class="border-t border-border px-5 py-4">{{ $systemLinks->links() }}</div> @endif
            @endif
        </div>
    </div>
@endsection
