@extends('layouts.admin')

@section('title', 'Agenda & Kegiatan')
@section('breadcrumb', 'Agenda & Kegiatan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Agenda Kajian &amp; Jadwal Kegiatan</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">
                    Kelola urutan tampil, jadwal, pemateri, sorotan, serta status publikasi agenda pada portal.
                </p>
            </div>

            @can('agenda.tambah')
                <a href="{{ route('admin.agendas.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah Agenda</span>
                </a>
            @endcan
        </div>

        {{-- Toolbar Filter --}}
        <form method="GET" action="{{ route('admin.agendas.index') }}" class="rounded-lg border border-border bg-surface-card p-4 shadow-card">
            <div class="grid grid-cols-1 gap-3 md:grid-cols-2 xl:grid-cols-6">
                <input
                    type="search"
                    name="q"
                    value="{{ request('q') }}"
                    placeholder="Cari judul, pemateri, lokasi..."
                    aria-label="Cari agenda"
                    class="uia-input xl:col-span-2"
                >

                <select name="jenis" aria-label="Filter jenis" class="uia-select">
                    <option value="">Semua Jenis</option>
                    <option value="Agenda Kajian" @selected(request('jenis') === 'Agenda Kajian')>Agenda Kajian</option>
                    <option value="Jadwal Kegiatan" @selected(request('jenis') === 'Jadwal Kegiatan')>Jadwal Kegiatan</option>
                </select>

                <select name="kategori" aria-label="Filter kategori" class="uia-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat }}" @selected(request('kategori') === $cat)>{{ $cat }}</option>
                    @endforeach
                </select>

                <select name="publikasi" aria-label="Filter publikasi" class="uia-select">
                    <option value="">Semua Publikasi</option>
                    <option value="Published" @selected(request('publikasi') === 'Published')>Published</option>
                    <option value="Draft" @selected(request('publikasi') === 'Draft')>Draft</option>
                </select>

                <div class="flex items-center gap-2">
                    <button type="submit" class="uia-btn-primary flex-1 px-4 py-2 text-label-md">Filter</button>
                    @if (request()->hasAny(['q', 'jenis', 'kategori', 'publikasi', 'status', 'is_active']))
                        <a href="{{ route('admin.agendas.index') }}" class="uia-btn-outline px-3 py-2 text-label-md">Reset</a>
                    @endif
                </div>
            </div>
        </form>

        {{-- Tabel CRUD Agenda --}}
        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            @if ($agendas->isEmpty())
                <div class="p-6">
                    <x-empty-state title="Belum Ada Agenda" description="Tidak ada data agenda yang sesuai dengan filter saat ini.">
                        @can('agenda.tambah')
                            <a href="{{ route('admin.agendas.create') }}" class="uia-btn-primary">Tambah Agenda</a>
                        @endcan
                    </x-empty-state>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[980px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Urutan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Poster &amp; Kegiatan</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Kategori</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Jadwal &amp; Lokasi</th>
                                <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Status</th>
                                @can('agenda.terbitkan')
                                    <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Tampil</th>
                                    <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Sorotan</th>
                                @endcan
                                <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @foreach ($agendas as $agenda)
                                @php
                                    $imgUrl = $agenda->gambar
                                        ? (str_starts_with($agenda->gambar, 'images/') ? asset($agenda->gambar) : asset('storage/' . ltrim($agenda->gambar, '/')))
                                        : null;
                                @endphp
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="whitespace-nowrap px-4 py-3.5 tabular-nums">
                                        <div class="flex items-center gap-1.5">
                                            @can('agenda.terbitkan')
                                                <div class="flex flex-col">
                                                    <form method="POST" action="{{ route('admin.agendas.update-order', $agenda) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="direction" value="up">
                                                        <button type="submit" title="Naikkan urutan" aria-label="Naikkan urutan" class="rounded p-0.5 text-on-surface-secondary hover:bg-soft-emerald hover:text-primary">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 15.75 7.5-7.5 7.5 7.5" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                    <form method="POST" action="{{ route('admin.agendas.update-order', $agenda) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <input type="hidden" name="direction" value="down">
                                                        <button type="submit" title="Turunkan urutan" aria-label="Turunkan urutan" class="rounded p-0.5 text-on-surface-secondary hover:bg-soft-emerald hover:text-primary">
                                                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                </div>
                                            @endcan
                                            <span class="font-label text-label-md text-on-surface">{{ $agenda->urutan }}</span>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <div class="flex items-center gap-3">
                                            @if ($imgUrl)
                                                <img src="{{ $imgUrl }}" alt="{{ $agenda->judul }}" class="h-12 w-16 shrink-0 rounded-control border border-border object-cover">
                                            @else
                                                <span class="flex h-12 w-16 shrink-0 items-center justify-center rounded-control bg-soft-emerald text-primary/60 text-[10px] font-semibold">Poster</span>
                                            @endif
                                            <div class="min-w-0">
                                                <p class="font-label text-label-lg text-on-surface line-clamp-1">{{ $agenda->judul }}</p>
                                                <p class="text-label-sm text-on-surface-secondary">{{ $agenda->pemateri }}</p>
                                            </div>
                                        </div>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <x-badge-status :status="$agenda->kategori" :label="$agenda->kategori" />
                                    </td>

                                    <td class="whitespace-nowrap px-4 py-3.5 text-body-sm tabular-nums">
                                        <p class="font-medium text-on-surface">{{ $agenda->tanggal_mulai?->locale('id')->translatedFormat('d M Y') }}</p>
                                        <p class="text-label-sm text-on-surface-secondary">
                                            {{ str_replace(':', '.', substr((string) $agenda->jam_mulai, 0, 5)) }}–{{ str_replace(':', '.', substr((string) $agenda->jam_selesai, 0, 5)) }} WIB • {{ $agenda->lokasi }}
                                        </p>
                                    </td>

                                    <td class="px-4 py-3.5">
                                        <div class="flex flex-col items-start gap-1">
                                            <x-badge-status :status="$agenda->status_acara" />
                                            <x-badge-status :status="$agenda->publikasi" :label="$agenda->publikasi" />
                                        </div>
                                    </td>

                                    @can('agenda.terbitkan')
                                        <td class="px-4 py-3.5 text-center">
                                            <form method="POST" action="{{ route('admin.agendas.toggle-active', $agenda) }}" class="inline-flex">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    role="switch"
                                                    aria-checked="{{ $agenda->is_active ? 'true' : 'false' }}"
                                                    aria-label="Ubah status tampil publik"
                                                    class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors {{ $agenda->is_active ? 'bg-primary' : 'bg-slate-200' }}"
                                                >
                                                    <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $agenda->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                                </button>
                                            </form>
                                        </td>

                                        <td class="px-4 py-3.5 text-center">
                                            <form method="POST" action="{{ route('admin.agendas.toggle-featured', $agenda) }}" class="inline-flex">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    title="{{ $agenda->is_featured ? 'Hapus dari sorotan' : 'Jadikan sorotan' }}"
                                                    aria-label="Ubah status sorotan agenda"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-full transition-colors {{ $agenda->is_featured ? 'bg-soft-gold text-accent ring-1 ring-accent/40' : 'bg-surface text-slate-400 hover:text-accent' }}"
                                                >
                                                    <svg class="h-4 w-4" fill="{{ $agenda->is_featured ? 'currentColor' : 'none' }}" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M11.48 3.499a.562.562 0 0 1 1.04 0l2.125 5.111a.563.563 0 0 0 .475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 0 0-.182.557l1.285 5.385a.562.562 0 0 1-.84.61l-4.725-2.885a.562.562 0 0 0-.586 0L6.982 20.54a.562.562 0 0 1-.84-.61l1.285-5.386a.562.562 0 0 0-.182-.557l-4.204-3.602a.562.562 0 0 1 .321-.988l5.518-.442a.563.563 0 0 0 .475-.345L11.48 3.5Z" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    @endcan

                                    <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                        <div class="inline-flex items-center gap-1.5">
                                            @can('update', $agenda)
                                                <a href="{{ route('admin.agendas.edit', $agenda) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald transition-colors hover:bg-primary hover:text-white">
                                                    Ubah
                                                </a>
                                            @endcan

                                            @can('delete', $agenda)
                                                <button
                                                    type="button"
                                                    @click="$dispatch('open-modal-hapus', {
                                                        action: @js(route('admin.agendas.destroy', $agenda)),
                                                        title: 'Hapus Agenda',
                                                        message: 'Agenda dan poster terkait akan dihapus secara permanen.',
                                                        itemName: @js($agenda->judul),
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

                @if ($agendas->hasPages())
                    <div class="border-t border-border px-5 py-4">
                        {{ $agendas->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>
@endsection
