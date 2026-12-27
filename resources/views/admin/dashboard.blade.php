@extends('layouts.admin')

@section('title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@section('content')
    <div class="space-y-6">
        {{-- Sapaan & Aksi Cepat --}}
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">
                    Assalamu&#39;alaikum, {{ auth()->user()->name }}
                </h1>
                <p class="mt-1 text-body-md text-on-surface-secondary">
                    @if ($isSuperAdmin)
                        Ringkasan aktivitas konten dan jadwal portal Universitas Islam Al-Hikmah.
                    @else
                        Ringkasan draf berita, pengumuman, dan usulan agenda yang Anda kelola.
                    @endif
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                @can('agenda.tambah')
                    <a href="{{ route('admin.agendas.create') }}" class="uia-btn-primary px-4 py-2.5 text-label-md">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                        </svg>
                        <span>Tambah Agenda</span>
                    </a>
                @endcan
                @can('berita.tambah')
                    <a href="{{ route('admin.news.create') }}" class="uia-btn-outline px-4 py-2.5 text-label-md">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Z" />
                        </svg>
                        <span>Tulis Berita</span>
                    </a>
                @endcan
            </div>
        </div>

        {{-- Baris 5 Kartu Statistik Utama --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
            <article class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-title text-2xl font-bold text-on-surface tabular-nums">{{ $stats['total_berita'] }}</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-soft-emerald text-primary" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 0 1-2.25 2.25M16.5 7.5V18a2.25 2.25 0 0 0 2.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 0 0 2.25 2.25h13.5" />
                        </svg>
                    </span>
                </div>
                <p class="text-body-sm text-on-surface-secondary">Total Berita ({{ $stats['berita_terbit'] }} terbit)</p>
            </article>

            <article class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-title text-2xl font-bold text-on-surface tabular-nums">{{ $stats['pengumuman_aktif'] }}</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-soft-gold text-amber-700" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282" />
                        </svg>
                    </span>
                </div>
                <p class="text-body-sm text-on-surface-secondary">Pengumuman Aktif</p>
            </article>

            <article class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-title text-2xl font-bold text-on-surface tabular-nums">{{ $stats['agenda_mendatang'] }}</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-soft-emerald text-primary" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                    </span>
                </div>
                <p class="text-body-sm text-on-surface-secondary">Agenda Mendatang</p>
            </article>

            <article class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-title text-2xl font-bold text-on-surface tabular-nums">{{ $stats['total_prodi'] }}</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-soft-emerald text-primary" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.62 48.62 0 0 1 12 20.904a48.62 48.62 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814" />
                        </svg>
                    </span>
                </div>
                <p class="text-body-sm text-on-surface-secondary">Program Studi Aktif</p>
            </article>

            <article class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-5 shadow-card">
                <div class="flex items-center justify-between gap-2">
                    <span class="font-title text-2xl font-bold text-on-surface tabular-nums">{{ $stats['total_fasilitas'] }}</span>
                    <span class="flex h-10 w-10 items-center justify-center rounded-md bg-soft-emerald text-primary" aria-hidden="true">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m3-3H15m-1.5 3H15" />
                        </svg>
                    </span>
                </div>
                <p class="text-body-sm text-on-surface-secondary">Fasilitas Kampus</p>
            </article>
        </div>

        {{-- Baris Ringkasan Tambahan Agenda --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="flex items-center justify-between rounded-md border border-border bg-surface-card px-5 py-3.5 shadow-card">
                <span class="text-body-sm text-on-surface-secondary">Total Agenda Kajian</span>
                <span class="font-title text-title-md text-primary tabular-nums">{{ $stats['agenda_kajian'] }}</span>
            </div>
            <div class="flex items-center justify-between rounded-md border border-border bg-surface-card px-5 py-3.5 shadow-card">
                <span class="text-body-sm text-on-surface-secondary">Total Jadwal Kegiatan</span>
                <span class="font-title text-title-md text-primary tabular-nums">{{ $stats['jadwal_kegiatan'] }}</span>
            </div>
            <div class="flex items-center justify-between rounded-md border border-border bg-surface-card px-5 py-3.5 shadow-card">
                <span class="text-body-sm text-on-surface-secondary">Agenda Draf / Nonaktif</span>
                <span class="font-title text-title-md text-on-surface tabular-nums">{{ $stats['draft_nonaktif'] }}</span>
            </div>
        </div>

        {{-- 2 Tabel Ringkasan 6/6 --}}
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            {{-- Agenda Kajian Terdekat --}}
            <section class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
                <div class="flex items-center justify-between gap-2 border-b border-border px-5 py-4">
                    <h2 class="font-title text-title-md text-on-surface">Agenda Kajian Terdekat</h2>
                    @can('agenda.lihat')
                        <a href="{{ route('admin.agendas.index') }}" class="whitespace-nowrap font-label text-label-md text-primary hover:text-primary-hover">
                            Lihat Semua →
                        </a>
                    @endcan
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[460px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-5 py-3 font-label text-label-md text-on-surface-secondary">Kegiatan</th>
                                <th class="px-5 py-3 font-label text-label-md text-on-surface-secondary">Jadwal</th>
                                <th class="px-5 py-3 text-right font-label text-label-md text-on-surface-secondary">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse ($upcomingAgendas as $agenda)
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-5 py-3.5">
                                        <p class="font-label text-label-lg text-on-surface line-clamp-1">{{ $agenda->judul }}</p>
                                        <p class="text-label-sm text-on-surface-secondary">{{ $agenda->lokasi }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-body-sm text-on-surface-secondary tabular-nums">
                                        {{ $agenda->tanggal_mulai?->locale('id')->translatedFormat('d M Y') }} • {{ str_replace(':', '.', substr((string) $agenda->jam_mulai, 0, 5)) }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <x-badge-status :status="$agenda->status_acara" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-8 text-center text-body-sm text-on-surface-secondary">
                                        Belum ada agenda yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            {{-- Berita Terbaru --}}
            <section class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
                <div class="flex items-center justify-between gap-2 border-b border-border px-5 py-4">
                    <h2 class="font-title text-title-md text-on-surface">Berita Terbaru</h2>
                    @can('berita.lihat')
                        <a href="{{ route('admin.news.index') }}" class="whitespace-nowrap font-label text-label-md text-primary hover:text-primary-hover">
                            Lihat Semua →
                        </a>
                    @endcan
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full min-w-[460px] border-collapse text-left">
                        <thead class="border-b border-border bg-surface">
                            <tr>
                                <th class="px-5 py-3 font-label text-label-md text-on-surface-secondary">Judul Berita</th>
                                <th class="px-5 py-3 font-label text-label-md text-on-surface-secondary">Tanggal</th>
                                <th class="px-5 py-3 text-right font-label text-label-md text-on-surface-secondary">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-border">
                            @forelse ($latestNews as $article)
                                <tr class="transition-colors hover:bg-soft-emerald/40">
                                    <td class="px-5 py-3.5">
                                        <p class="font-label text-label-lg text-on-surface line-clamp-1">{{ $article->judul }}</p>
                                        <p class="text-label-sm text-on-surface-secondary">{{ $article->kategori }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-body-sm text-on-surface-secondary tabular-nums">
                                        {{ $article->tanggal_terbit?->locale('id')->translatedFormat('d M Y') ?? 'Draf' }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <x-badge-status :status="$article->status" :label="$article->status === 'published' ? 'Published' : 'Draft'" />
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-5 py-8 text-center text-body-sm text-on-surface-secondary">
                                        Belum ada berita yang tercatat.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
