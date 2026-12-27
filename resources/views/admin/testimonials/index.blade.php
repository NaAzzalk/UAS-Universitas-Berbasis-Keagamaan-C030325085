@extends('layouts.admin')
@section('title', 'Testimoni')
@section('breadcrumb', 'Testimoni')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Testimoni Sivitas &amp; Mitra</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola kutipan alumni, mahasiswa, orang tua, dan mitra industri.</p>
            </div>
            <a href="{{ route('admin.testimonials.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Testimoni</a>
        </div>
        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($testimonials->isEmpty())
                <div class="p-6"><x-empty-state title="Belum Ada Testimoni" /></div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[700px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Nama &amp; Kutipan</th>
                                <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($testimonials as $t)
                                @php $img = $t->foto ? (str_starts_with($t->foto, 'images/') ? asset($t->foto) : asset('storage/' . ltrim($t->foto, '/'))) : null; @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-4 py-3.5 font-label text-label-md tabular-nums">{{ $t->urutan }}</td>
                                    <td class="px-4 py-3.5">
                                        <div class="flex items-start gap-3">
                                            @if ($img)
                                                <img src="{{ $img }}" alt="{{ $t->nama }}" class="h-10 w-10 shrink-0 rounded-full border border-accent/40 object-cover">
                                            @else
                                                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-soft-emerald font-label text-label-sm text-primary">{{ mb_strtoupper(mb_substr($t->nama, 0, 2)) }}</span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-on-surface">{{ $t->nama }} <span class="font-normal text-on-surface-secondary">• {{ $t->asal_status }}</span></p>
                                                <p class="mt-0.5 text-body-sm text-on-surface-secondary line-clamp-2">{{ $t->isi_testimoni }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 text-center">
                                        <form method="POST" action="{{ route('admin.testimonials.toggle-active', $t) }}" class="inline-flex">
                                            @csrf @method('PATCH')
                                            <button type="submit" role="switch" aria-checked="{{ $t->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $t->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                                <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $t->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                            </button>
                                        </form>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a href="{{ route('admin.testimonials.edit', $t) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.testimonials.destroy', $t)), title: 'Hapus Testimoni', itemName: @js($t->nama) })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                @if ($testimonials->hasPages()) <div class="border-t border-border px-5 py-4">{{ $testimonials->links() }}</div> @endif
            @endif
        </div>
    </div>
@endsection
