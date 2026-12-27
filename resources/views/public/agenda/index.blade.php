@extends('layouts.public')

@section('title', 'Agenda Kajian & Jadwal Kegiatan')
@section('description', 'Jadwal kajian ilmiah, seminar nasional, dan agenda kegiatan resmi Universitas Islam Al-Hikmah.')

@section('content')
    {{-- Header Banner #064e3b + Watermark --}}
    <section class="relative overflow-hidden bg-primary pt-10 pb-20 text-white sm:pt-12 sm:pb-24">
        <x-watermark size="lg" position="top-right" opacity="opacity-[0.06]" />
        <x-watermark size="sm" position="bottom-left" opacity="opacity-[0.04]" />

        <div class="uia-container relative z-10 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl space-y-2.5">
                <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-label-sm text-white/75">
                    <a href="{{ route('home') }}" class="transition-colors hover:text-white">Beranda</a>
                    <span aria-hidden="true">/</span>
                    <span class="font-semibold text-white">Agenda Kajian</span>
                </nav>

                <h1 class="font-display text-display-lg-mobile font-bold text-white sm:text-headline-lg">
                    Agenda Kajian &amp; Jadwal Kegiatan
                </h1>
                <p class="text-body-md text-white/85">
                    Ikuti jadwal kajian ilmiah, seminar nasional, dan agenda keislaman resmi Universitas Islam Al-Hikmah.
                </p>
            </div>

            {{-- Statistik Ringkas --}}
            <div class="grid grid-cols-3 gap-3 sm:gap-4">
                <div class="rounded-md border border-white/15 bg-white/10 px-4 py-3 text-center backdrop-blur-sm">
                    <p class="font-title text-title-lg font-bold text-accent tabular-nums">{{ $stats['kajian'] }}</p>
                    <p class="mt-0.5 text-[11px] font-medium text-white/85 sm:text-label-sm">Agenda Kajian</p>
                </div>
                <div class="rounded-md border border-white/15 bg-white/10 px-4 py-3 text-center backdrop-blur-sm">
                    <p class="font-title text-title-lg font-bold text-accent tabular-nums">{{ $stats['kegiatan'] }}</p>
                    <p class="mt-0.5 text-[11px] font-medium text-white/85 sm:text-label-sm">Kegiatan</p>
                </div>
                <div class="rounded-md border border-white/15 bg-white/10 px-4 py-3 text-center backdrop-blur-sm">
                    <p class="font-title text-title-lg font-bold text-white tabular-nums">{{ $stats['akan_datang'] }}</p>
                    <p class="mt-0.5 text-[11px] font-medium text-white/85 sm:text-label-sm">Akan Datang</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Konten Utama & Toolbar Filter Tumpang Tindih --}}
    <section
        x-data="{ viewMode: @js($mode) }"
        class="relative z-20 -mt-12 pb-16"
    >
        <div class="uia-container space-y-8">
            {{-- Toolbar Filter Putih --}}
            <form
                method="GET"
                action="{{ route('agenda.index') }}"
                class="rounded-lg border border-border bg-surface-card p-3.5 shadow-toolbar sm:p-4"
            >
                <input type="hidden" name="mode" :value="viewMode">

                <div class="flex flex-col gap-3 xl:flex-row xl:items-center">
                    {{-- Input Pencarian --}}
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute top-1/2 left-3.5 h-4 w-4 -translate-y-1/2 text-on-surface-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                        <input
                            type="search"
                            name="q"
                            value="{{ $filters['q'] }}"
                            placeholder="Cari judul, pemateri, atau lokasi..."
                            aria-label="Cari agenda"
                            class="uia-input pl-10"
                        >
                    </div>

                    {{-- Dropdown Filter --}}
                    <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 xl:flex xl:items-center">
                        <select name="bulan" onchange="this.form.submit()" aria-label="Filter bulan" class="uia-select xl:w-44">
                            <option value="">Semua Bulan</option>
                            @foreach ($monthOptions as $ym => $label)
                                <option value="{{ $ym }}" @selected($filters['bulan'] === $ym)>{{ $label }}</option>
                            @endforeach
                        </select>

                        <select name="kategori" onchange="this.form.submit()" aria-label="Filter kategori" class="uia-select xl:w-44">
                            <option value="">Semua Kategori</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat }}" @selected($filters['kategori'] === $cat)>{{ $cat }}</option>
                            @endforeach
                        </select>

                        <select name="status" onchange="this.form.submit()" aria-label="Filter status" class="uia-select col-span-2 sm:col-span-1 xl:w-40">
                            <option value="">Semua Status</option>
                            @foreach ($statuses as $st)
                                <option value="{{ $st }}" @selected($filters['status'] === $st)>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Tombol Cari / Reset & Tab Tersegmentasi --}}
                    <div class="flex flex-wrap items-center justify-between gap-2.5">
                        <div class="flex items-center gap-2">
                            <button type="submit" class="uia-btn-primary px-4 py-2 text-label-md">
                                Filter
                            </button>
                            @if (array_filter($filters))
                                <a href="{{ route('agenda.index', ['mode' => $mode]) }}" class="uia-btn-outline px-3 py-2 text-label-md">
                                    Reset
                                </a>
                            @endif
                        </div>

                        <div class="inline-flex items-center rounded-control border border-border bg-surface p-1" role="tablist" aria-label="Mode tampilan agenda">
                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(viewMode === 'kartu').toString()"
                                @click="viewMode = 'kartu'; window.history.replaceState({}, '', '{{ route('agenda.index') }}?' + new URLSearchParams({ ...Object.fromEntries(new URLSearchParams(window.location.search)), mode: 'kartu' }).toString())"
                                :class="viewMode === 'kartu' ? 'bg-primary text-white shadow-sm' : 'text-on-surface-secondary hover:text-primary'"
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-sm px-3 py-1.5 font-label text-label-md transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 0 1 6 3.75h2.25A2.25 2.25 0 0 1 10.5 6v2.25a2.25 2.25 0 0 1-2.25 2.25H6a2.25 2.25 0 0 1-2.25-2.25V6ZM3.75 15.75A2.25 2.25 0 0 1 6 13.5h2.25a2.25 2.25 0 0 1 2.25 2.25V18a2.25 2.25 0 0 1-2.25 2.25H6A2.25 2.25 0 0 1 3.75 18v-2.25ZM13.5 6a2.25 2.25 0 0 1 2.25-2.25H18A2.25 2.25 0 0 1 20.25 6v2.25A2.25 2.25 0 0 1 18 10.5h-2.25a2.25 2.25 0 0 1-2.25-2.25V6ZM13.5 15.75a2.25 2.25 0 0 1 2.25-2.25H18a2.25 2.25 0 0 1 2.25 2.25V18A2.25 2.25 0 0 1 18 20.25h-2.25A2.25 2.25 0 0 1 13.5 18v-2.25Z" />
                                </svg>
                                <span class="hidden sm:inline">Daftar Kartu</span>
                            </button>

                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(viewMode === 'tabel').toString()"
                                @click="viewMode = 'tabel'; window.history.replaceState({}, '', '{{ route('agenda.index') }}?' + new URLSearchParams({ ...Object.fromEntries(new URLSearchParams(window.location.search)), mode: 'tabel' }).toString())"
                                :class="viewMode === 'tabel' ? 'bg-primary text-white shadow-sm' : 'text-on-surface-secondary hover:text-primary'"
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-sm px-3 py-1.5 font-label text-label-md transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 12h16.5m-16.5 3.75h16.5M3.75 19.5h16.5M5.625 4.5h12.75a1.875 1.875 0 0 1 0 3.75H5.625a1.875 1.875 0 0 1 0-3.75Z" />
                                </svg>
                                <span class="hidden sm:inline">Tabel Jadwal</span>
                            </button>

                            <button
                                type="button"
                                role="tab"
                                :aria-selected="(viewMode === 'kalender').toString()"
                                @click="viewMode = 'kalender'; window.history.replaceState({}, '', '{{ route('agenda.index') }}?' + new URLSearchParams({ ...Object.fromEntries(new URLSearchParams(window.location.search)), mode: 'kalender' }).toString())"
                                :class="viewMode === 'kalender' ? 'bg-primary text-white shadow-sm' : 'text-on-surface-secondary hover:text-primary'"
                                class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-sm px-3 py-1.5 font-label text-label-md transition-colors"
                            >
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                </svg>
                                <span class="hidden sm:inline">Kalender</span>
                            </button>
                        </div>
                    </div>
                </div>
            </form>

            {{-- MODE 1: DAFTAR KARTU --}}
            <div x-show="viewMode === 'kartu'" @if ($mode !== 'kartu') x-cloak @endif class="space-y-8">
                @if ($agendas->isEmpty())
                    <x-empty-state
                        title="Agenda Tidak Ditemukan"
                        description="Tidak ada kajian atau kegiatan yang sesuai dengan filter pencarian Anda."
                    >
                        <a href="{{ route('agenda.index') }}" class="uia-btn-primary">Tampilkan Semua Agenda</a>
                    </x-empty-state>
                @else
                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3 lg:gap-6">
                        @foreach ($agendas as $agenda)
                            <x-card.agenda :item="$agenda" variant="poster" :show-share="true" />
                        @endforeach
                    </div>

                    @if ($agendas->hasPages())
                        <div class="flex justify-center pt-2">
                            {{ $agendas->links() }}
                        </div>
                    @endif
                @endif
            </div>

            {{-- MODE 2: TABEL JADWAL --}}
            <div x-show="viewMode === 'tabel'" @if ($mode !== 'tabel') x-cloak @endif>
                @if ($tableAgendas->isEmpty())
                    <x-empty-state
                        title="Jadwal Tidak Ditemukan"
                        description="Tidak ada agenda yang sesuai dengan filter pencarian Anda."
                    >
                        <a href="{{ route('agenda.index', ['mode' => 'tabel']) }}" class="uia-btn-primary">Reset Filter</a>
                    </x-empty-state>
                @else
                    <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
                        <div class="overflow-x-auto">
                            <table class="w-full min-w-[760px] border-collapse text-left">
                                <thead class="border-b border-border bg-surface">
                                    <tr>
                                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface-secondary">Tanggal &amp; Jam</th>
                                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface-secondary">Kegiatan &amp; Pemateri</th>
                                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface-secondary">Kategori</th>
                                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface-secondary">Lokasi</th>
                                        <th scope="col" class="px-5 py-3.5 font-label text-label-md text-on-surface-secondary">Status</th>
                                        <th scope="col" class="px-5 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-border">
                                    @foreach ($tableAgendas as $agenda)
                                        @php
                                            $tgl = \Illuminate\Support\Carbon::parse($agenda['tanggal'])->locale('id')->translatedFormat('d M Y');
                                            $mulai = str_replace(':', '.', $agenda['jam_mulai']);
                                            $selesai = str_replace(':', '.', $agenda['jam_selesai']);
                                        @endphp
                                        <tr class="transition-colors ease-state-change hover:bg-soft-emerald/50">
                                            <td class="whitespace-nowrap px-5 py-4 tabular-nums">
                                                <p class="font-label text-label-md text-on-surface">{{ $tgl }}</p>
                                                <p class="text-label-sm text-on-surface-secondary">{{ $mulai }}–{{ $selesai }} WIB</p>
                                            </td>
                                            <td class="px-5 py-4">
                                                <p class="font-title text-title-sm text-on-surface">{{ $agenda['judul'] }}</p>
                                                <p class="text-body-sm text-on-surface-secondary">{{ $agenda['pemateri'] }}</p>
                                            </td>
                                            <td class="px-5 py-4">
                                                <x-badge-status :status="$agenda['kategori']" :label="$agenda['kategori']" />
                                            </td>
                                            <td class="px-5 py-4 text-body-sm text-on-surface-secondary">{{ $agenda['lokasi'] }}</td>
                                            <td class="px-5 py-4">
                                                <x-badge-status :status="$agenda['status_acara']" />
                                            </td>
                                            <td class="whitespace-nowrap px-5 py-4 text-right">
                                                <a href="{{ route('agenda.show', $agenda['slug']) }}" class="inline-flex items-center gap-1 rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald transition-colors hover:bg-primary hover:text-white">
                                                    Detail →
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>

            {{-- MODE 3: KALENDER BULANAN INTERAKTIF (Data JSON dari /agenda/events) --}}
            <div
                x-show="viewMode === 'kalender'"
                @if ($mode !== 'kalender') x-cloak @endif
                x-data="uiaAgendaCalendar({
                    eventsUrl: @js(route('agenda.events')),
                    initialYear: 2026,
                    initialMonth: 12,
                    initialSelected: '2026-12-28',
                    filters: @js($filters),
                })"
                class="grid grid-cols-1 items-start gap-6 lg:grid-cols-12"
            >
                {{-- Kiri 8 kolom: Grid Kalender --}}
                <div class="rounded-lg border border-border bg-surface-card p-4 shadow-card sm:p-6 lg:col-span-8">
                    <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <h2 class="font-title text-title-lg text-on-surface" x-text="monthTitle">Desember 2026</h2>
                            <span x-show="loading" x-cloak class="text-label-sm text-primary">Memuat…</span>
                        </div>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="prevMonth()" aria-label="Bulan sebelumnya" class="inline-flex h-9 w-9 items-center justify-center rounded-control border border-border bg-surface-card text-on-surface-secondary transition-colors hover:bg-soft-emerald hover:text-primary">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
                                </svg>
                            </button>
                            <button type="button" @click="goToday()" class="rounded-control border border-border bg-surface-card px-3.5 py-1.5 font-label text-label-md text-on-surface transition-colors hover:bg-soft-emerald hover:text-primary">
                                Hari Ini
                            </button>
                            <button type="button" @click="nextMonth()" aria-label="Bulan berikutnya" class="inline-flex h-9 w-9 items-center justify-center rounded-control border border-border bg-surface-card text-on-surface-secondary transition-colors hover:bg-soft-emerald hover:text-primary">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <p x-show="error" x-cloak x-text="error" role="alert" class="mb-4 rounded-control border border-danger/25 bg-rose-50 px-3.5 py-2 text-body-sm text-danger"></p>

                    {{-- Header Hari Sen–Min --}}
                    <div class="grid grid-cols-7 gap-1.5 border-b border-border pb-2 text-center sm:gap-2">
                        @foreach (['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $hari)
                            <div class="font-label text-label-sm text-on-surface-secondary">{{ $hari }}</div>
                        @endforeach
                    </div>

                    {{-- Grid Tanggal --}}
                    <div class="mt-2 grid grid-cols-7 gap-1.5 sm:gap-2">
                        <template x-for="cell in cells" :key="cell.iso">
                            <button
                                type="button"
                                @click="selectDate(cell)"
                                :class="{
                                    'bg-soft-gold border-accent ring-1 ring-accent/40': selectedDate === cell.iso,
                                    'bg-surface-card border-border hover:border-primary/40 hover:bg-soft-emerald/40': selectedDate !== cell.iso && cell.inMonth,
                                    'bg-surface/60 border-border/60 text-on-surface-secondary/50': !cell.inMonth && selectedDate !== cell.iso,
                                }"
                                class="flex min-h-[58px] flex-col items-start justify-between rounded-md border p-1.5 text-left transition-colors sm:min-h-[76px] sm:p-2"
                            >
                                <span
                                    :class="{
                                        'bg-primary text-white': selectedDate === cell.iso,
                                        'bg-soft-emerald text-primary font-bold': selectedDate !== cell.iso && cell.iso === todayDate,
                                        'text-on-surface': selectedDate !== cell.iso && cell.iso !== todayDate && cell.inMonth,
                                        'text-on-surface-secondary/50': !cell.inMonth && selectedDate !== cell.iso,
                                    }"
                                    class="inline-flex h-6 w-6 items-center justify-center rounded-full font-label text-label-sm tabular-nums"
                                    x-text="cell.day"
                                ></span>

                                <div class="flex flex-wrap items-center gap-1 pt-1">
                                    <template x-for="ev in eventsFor(cell.iso)" :key="ev.id">
                                        <span :class="dotColor(ev)" class="inline-block h-2 w-2 rounded-full" :title="ev.judul"></span>
                                    </template>
                                </div>
                            </button>
                        </template>
                    </div>

                    {{-- Legenda Kategori --}}
                    <div class="mt-5 flex flex-wrap items-center gap-5 border-t border-border pt-4 text-label-sm text-on-surface-secondary">
                        <span class="inline-flex items-center gap-2">
                            <x-badge-status variant="dot" status="kajian" label="Kajian" />
                            <span>Kajian</span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <x-badge-status variant="dot" status="seminar" label="Seminar" />
                            <span>Seminar</span>
                        </span>
                        <span class="inline-flex items-center gap-2">
                            <x-badge-status variant="dot" status="kegiatan kampus" label="Kegiatan Kampus" />
                            <span>Kegiatan Kampus</span>
                        </span>
                    </div>
                </div>

                {{-- Kanan 4 kolom: Panel Detail Tanggal Sticky --}}
                <aside class="space-y-4 rounded-lg border border-border bg-surface-card p-5 shadow-card lg:sticky lg:top-24 lg:col-span-4 sm:p-6">
                    <div class="flex items-center justify-between gap-2">
                        <h2 class="font-title text-title-md text-on-surface">
                            Agenda <span x-text="selectedDateLabel"></span>
                        </h2>
                        <span class="whitespace-nowrap rounded-full bg-soft-emerald px-2.5 py-0.5 font-label text-label-sm text-on-soft-emerald tabular-nums" x-text="`${selectedEvents.length} Kegiatan`"></span>
                    </div>

                    <template x-if="selectedEvents.length === 0">
                        <div class="rounded-md border border-dashed border-border bg-surface px-4 py-8 text-center">
                            <p class="font-label text-label-md text-on-surface">Tidak ada agenda</p>
                            <p class="mt-1 text-body-sm text-on-surface-secondary">Pilih tanggal bertitik warna untuk melihat jadwal kegiatan.</p>
                        </div>
                    </template>

                    <div class="space-y-3">
                        <template x-for="ev in selectedEvents" :key="ev.id">
                            <article class="space-y-3 rounded-md border border-border bg-surface/50 p-4">
                                <div>
                                    <span :class="badgeClass(ev)" class="inline-flex items-center whitespace-nowrap rounded-full border px-2.5 py-0.5 font-label text-label-sm" x-text="ev.kategori"></span>
                                    <h3 class="mt-2 font-title text-title-sm text-on-surface" x-text="ev.judul"></h3>
                                </div>

                                <div class="space-y-1 text-body-sm text-on-surface-secondary tabular-nums">
                                    <p x-text="ev.waktu"></p>
                                    <p x-text="ev.lokasi"></p>
                                    <p x-text="ev.pemateri"></p>
                                </div>

                                <a :href="ev.url" class="uia-btn-outline w-full border-primary/40 py-2 text-label-md text-primary hover:bg-primary hover:text-white">
                                    Lihat Detail
                                </a>
                            </article>
                        </template>
                    </div>
                </aside>
            </div>
        </div>
    </section>
@endsection
