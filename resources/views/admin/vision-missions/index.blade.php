@extends('layouts.admin')
@section('title', 'Visi & Misi')
@section('breadcrumb', 'Visi & Misi')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Visi, Misi &amp; Tujuan</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola pernyataan visi, butir misi, dan tujuan strategis universitas.</p>
            </div>
            <a href="{{ route('admin.vision-missions.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Data</a>
        </div>
        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($visionMissions->isEmpty())
                <div class="p-6"><x-empty-state title="Belum Ada Data" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[680px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Jenis</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Isi Pernyataan</th>
                                <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($visionMissions as $vm)
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5 font-label text-label-md tabular-nums">{{ $vm->urutan }}</td>
                                    <td class="px-4 py-3.5"><x-badge-status :status="$vm->jenis === 'visi' ? 'baru' : ($vm->jenis === 'misi' ? 'kajian' : 'seminar')" :label="ucfirst($vm->jenis)" /></td>
                                    <td class="px-4 py-3.5 text-body-sm text-on-surface">{{ $vm->isi }}</td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.vision-missions.toggle-active', $vm) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" role="switch" aria-checked="{{ $vm->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $vm->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $vm->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.vision-missions.edit', $vm) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.vision-missions.destroy', $vm)), title: 'Hapus Pernyataan', itemName: @js(\Illuminate\Support\Str::limit($vm->isi, 70)) })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($visionMissions->hasPages()) <div class="border-t border-border px-5 py-4">{{ $visionMissions->links() }}</div> @endif
            @endif
        </div>
    </div>
@endsection
