@props([
    'name' => 'gambar',
    'label' => 'Unggah Gambar',
    'current' => null,
    'hint' => 'Format JPG, PNG, atau WEBP. Ukuran maksimal 2 MB.',
    'maxMb' => 2,
    'required' => false,
    'aspect' => 'aspect-video',
])

@php
    $inputId = $name . '-' . \Illuminate\Support\Str::random(6);
@endphp

<div
    x-data="uiaImagePreview({ initialUrl: @js($current ?? ''), maxMb: @js($maxMb) })"
    {{ $attributes->merge(['class' => 'space-y-2']) }}
>
    @if ($label)
        <label for="{{ $inputId }}" class="block font-label text-label-md text-on-surface">
            {{ $label }}
            @if ($required)
                <span class="text-danger" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="flex flex-col gap-4 rounded-lg border border-dashed border-border bg-surface p-4 sm:flex-row sm:items-center">
        {{-- Area pratinjau --}}
        <div class="relative w-full shrink-0 overflow-hidden rounded-md border border-border bg-surface-card sm:w-44 {{ $aspect }}">
            <template x-if="previewUrl">
                <img
                    :src="previewUrl"
                    alt="Pratinjau gambar"
                    class="h-full w-full object-cover"
                >
            </template>

            <template x-if="!previewUrl">
                <div class="flex h-full w-full flex-col items-center justify-center gap-1 p-3 text-center text-on-surface-secondary">
                    <svg class="h-7 w-7 opacity-60" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909m-18 3.75h16.5a1.5 1.5 0 0 0 1.5-1.5V6a1.5 1.5 0 0 0-1.5-1.5H3.75A1.5 1.5 0 0 0 2.25 6v12a1.5 1.5 0 0 0 1.5 1.5Zm10.5-11.25h.008v.008h-.008V8.25Zm.375 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                    </svg>
                    <span class="text-label-sm">Belum ada gambar</span>
                </div>
            </template>
        </div>

        {{-- Kontrol unggah --}}
        <div class="flex-1 space-y-2">
            <input
                x-ref="input"
                id="{{ $inputId }}"
                type="file"
                name="{{ $name }}"
                accept="image/jpeg,image/png,image/webp"
                @change="onFileChange($event)"
                class="sr-only"
                @required($required && empty($current))
            >

            <div class="flex flex-wrap items-center gap-2">
                <label
                    for="{{ $inputId }}"
                    class="uia-btn-outline cursor-pointer px-4 py-2 text-label-md"
                >
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5m-13.5-9L12 3m0 0 4.5 4.5M12 3v13.5" />
                    </svg>
                    <span>Pilih Gambar</span>
                </label>

                <button
                    type="button"
                    x-show="fileName"
                    @click="resetSelection(true)"
                    class="rounded-control border border-border bg-surface-card px-3 py-2 font-label text-label-md text-danger transition-colors hover:bg-rose-50"
                >
                    Batalkan Pilihan
                </button>
            </div>

            <p x-show="fileName" x-text="fileName" class="truncate font-label text-label-sm text-primary"></p>
            <p class="text-label-sm text-on-surface-secondary">{{ $hint }}</p>
            <p x-show="error" x-text="error" role="alert" class="text-label-sm text-danger"></p>

            @error($name)
                <p role="alert" class="text-label-sm text-danger">{{ $message }}</p>
            @enderror
        </div>
    </div>
</div>
