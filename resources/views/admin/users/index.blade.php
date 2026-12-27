@extends('layouts.admin')
@section('title', 'Manajemen Pengguna')
@section('breadcrumb', 'Manajemen Pengguna')
@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="font-title text-2xl font-bold text-on-surface">Manajemen Pengguna &amp; Role</h1>
                <p class="mt-1 text-body-sm text-on-surface-secondary">Kelola akun pengelola portal, peran akses (Super Admin / Editor), dan status aktif akun.</p>
            </div>
            <a href="{{ route('admin.users.create') }}" class="uia-btn-primary shrink-0 px-4 py-2.5 text-label-md">Tambah Pengguna</a>
        </div>

        <form method="GET" action="{{ route('admin.users.index') }}" class="flex flex-col gap-3 rounded-lg border border-border bg-surface-card p-4 shadow-card sm:flex-row">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama atau email pengguna..." aria-label="Cari pengguna" class="uia-input flex-1">
            <div class="flex items-center gap-2">
                <button type="submit" class="uia-btn-primary px-4 py-2 text-label-md">Cari</button>
                @if (request('q')) <a href="{{ route('admin.users.index') }}" class="uia-btn-outline px-3 py-2 text-label-md">Reset</a> @endif
            </div>
        </form>

        <div class="overflow-hidden rounded-lg border border-border bg-surface-card shadow-card">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] border-collapse text-left">
                    <thead class="border-b border-border bg-surface">
                        <tr>
                            <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Nama &amp; Email</th>
                            <th class="px-4 py-3.5 font-label text-label-md text-on-surface-secondary">Role</th>
                            <th class="px-4 py-3.5 text-center font-label text-label-md text-on-surface-secondary">Aktif</th>
                            <th class="px-4 py-3.5 text-right font-label text-label-md text-on-surface-secondary">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @foreach ($users as $u)
                            @php
                                $roleName = $u->roles->first()?->name;
                                $isSelf = (int) $u->id === (int) auth()->id();
                            @endphp
                            <tr class="transition-colors hover:bg-soft-emerald/40">
                                <td class="px-4 py-3.5">
                                    <p class="font-label text-label-lg text-on-surface">
                                        {{ $u->name }}
                                        @if ($isSelf) <span class="ml-1 text-label-sm font-normal text-primary">(Anda)</span> @endif
                                    </p>
                                    <p class="text-label-sm text-on-surface-secondary">{{ $u->email }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($roleName === 'super_admin')
                                        <x-badge-status status="super_admin" label="Super Admin" />
                                    @elseif ($roleName === 'editor')
                                        <x-badge-status status="editor" label="Editor" />
                                    @else
                                        <x-badge-status status="nonaktif" label="Tanpa Role" />
                                    @endif
                                </td>
                                <td class="px-4 py-3.5 text-center">
                                    <form method="POST" action="{{ route('admin.users.toggle-active', $u) }}" class="inline-flex">
                                        @csrf @method('PATCH')
                                        <button type="submit" @disabled($isSelf) role="switch" aria-checked="{{ $u->is_active ? 'true' : 'false' }}" class="relative inline-flex h-6 w-11 items-center rounded-full transition-colors disabled:cursor-not-allowed disabled:opacity-50 {{ $u->is_active ? 'bg-primary' : 'bg-slate-200' }}">
                                            <span class="inline-block h-5 w-5 transform rounded-full bg-white shadow transition-transform {{ $u->is_active ? 'translate-x-5' : 'translate-x-0.5' }}"></span>
                                        </button>
                                    </form>
                                </td>
                                <td class="whitespace-nowrap px-4 py-3.5 text-right">
                                    <div class="inline-flex items-center gap-1.5">
                                        <a href="{{ route('admin.users.edit', $u) }}" class="rounded-control bg-soft-emerald px-3 py-1.5 font-label text-label-sm text-on-soft-emerald hover:bg-primary hover:text-white">Ubah</a>
                                        @if (! $isSelf)
                                            <button type="button" @click="$dispatch('open-modal-hapus', { action: @js(route('admin.users.destroy', $u)), title: 'Hapus Pengguna', message: 'Akun pengguna ini akan dihapus permanen.', itemName: @js($u->name . ' (' . $u->email . ')') })" class="rounded-control bg-danger px-3 py-1.5 font-label text-label-sm text-white hover:opacity-90">Hapus</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if ($users->hasPages()) <div class="border-t border-border px-5 py-4">{{ $users->links() }}</div> @endif
        </div>
    </div>
@endsection
