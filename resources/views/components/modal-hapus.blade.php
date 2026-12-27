@props([
    'action' => '',
    'title' => 'Konfirmasi Hapus Data',
    'message' => 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
    'buttonText' => 'Ya, Hapus',
    'eventName' => 'open-modal-hapus',
])

{{-- Dialog konfirmasi hapus berbasis Alpine.js (dapat dipicu global via $dispatch('open-modal-hapus', { action, title, message, itemName })) --}}
<div
    x-data="uiaModalHapus({
        action: @js($action),
        title: @js($title),
        message: @js($message),
        buttonText: @js($buttonText),
    })"
    x-on:{{ $eventName }}.window="showModal($event.detail)"
    x-on:keydown.escape.window="if (open) close()"
    x-show="open"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center p-4"
    role="dialog"
    aria-modal="true"
    aria-labelledby="uia-modal-hapus-title"
>
    {{-- Latar belakang gelap --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-state-change duration-state-change"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="close()"
        class="fixed inset-0 bg-slate-900/50 backdrop-blur-[1px]"
    ></div>

    {{-- Panel dialog --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-state-change duration-state-change"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-2"
        class="relative z-10 w-full max-w-md rounded-lg border border-border bg-surface-card p-6 shadow-xl"
    >
        <div class="flex items-start gap-4">
            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-rose-50 text-danger">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 0 1-2.244 2.077H8.084a2.25 2.25 0 0 1-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 0 0-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 0 1 3.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 0 0-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 0 0-7.5 0" />
                </svg>
            </div>

            <div class="flex-1">
                <h3 id="uia-modal-hapus-title" class="font-title text-title-md text-on-surface" x-text="title"></h3>
                <p class="mt-2 text-body-sm text-on-surface-secondary" x-text="message"></p>
                <p x-show="itemName" x-text="itemName" class="mt-2 rounded-control bg-surface px-3 py-2 font-label text-label-md text-on-surface"></p>
            </div>
        </div>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <button type="button" @click="close()" class="uia-btn-outline">
                Batal
            </button>

            <form method="POST" x-bind:action="action">
                @csrf
                @method('DELETE')
                <button type="submit" class="uia-btn-danger w-full sm:w-auto" x-text="buttonText"></button>
            </form>
        </div>
    </div>
</div>
