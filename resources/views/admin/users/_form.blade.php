@php
    $isEdit = isset($user);
    $currentRole = $isEdit ? ($user->roles->first()?->name ?? 'editor') : 'editor';
@endphp
<div class="max-w-2xl space-y-5 rounded-lg border border-border bg-surface-card p-6 shadow-card">
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="space-y-1.5">
            <label for="name" class="block font-label text-label-md">Nama Lengkap <span class="text-danger">*</span></label>
            <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}" required class="uia-input">
            @error('name') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="space-y-1.5">
            <label for="email" class="block font-label text-label-md">Alamat Email <span class="text-danger">*</span></label>
            <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required class="uia-input">
            @error('email') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
        <div class="space-y-1.5">
            <label for="password" class="block font-label text-label-md">Kata Sandi @if (! $isEdit)<span class="text-danger">*</span>@endif</label>
            <input id="password" type="password" name="password" @if (! $isEdit) required @endif class="uia-input" placeholder="{{ $isEdit ? 'Kosongkan bila tidak diubah' : 'Min. 8 karakter (huruf & angka)' }}">
            @error('password') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
        </div>
        <div class="space-y-1.5">
            <label for="password_confirmation" class="block font-label text-label-md">Konfirmasi Kata Sandi @if (! $isEdit)<span class="text-danger">*</span>@endif</label>
            <input id="password_confirmation" type="password" name="password_confirmation" @if (! $isEdit) required @endif class="uia-input">
        </div>
    </div>

    <div class="space-y-1.5">
        <label for="role" class="block font-label text-label-md">Peran (Role) <span class="text-danger">*</span></label>
        <select id="role" name="role" required class="uia-select">
            @foreach ($roles as $r)
                <option value="{{ $r }}" @selected(old('role', $currentRole) === $r)>
                    {{ $r === 'super_admin' ? 'Super Admin' : 'Editor' }}
                </option>
            @endforeach
        </select>
        @error('role') <p class="text-label-sm text-danger">{{ $message }}</p> @enderror
    </div>

    <x-toggle name="is_active" :checked="old('is_active', $user->is_active ?? true)" label="Akun Aktif" />

    <div class="flex flex-col-reverse gap-2.5 border-t border-border pt-4 sm:flex-row sm:justify-end">
        <a href="{{ route('admin.users.index') }}" class="uia-btn-outline">Batal</a>
        <button type="submit" class="uia-btn-primary">{{ $isEdit ? 'Simpan Perubahan' : 'Simpan Pengguna' }}</button>
    </div>
</div>
