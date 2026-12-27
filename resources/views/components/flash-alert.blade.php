@props([
    'type' => null,
    'message' => null,
    'autoDismiss' => true,
    'timeout' => 5000,
])

@php
    $sessionAlerts = [
        'success' => session('success'),
        'error' => session('error'),
        'warning' => session('warning'),
        'info' => session('info'),
        'status' => session('status'),
    ];

    $resolvedType = $type;
    $resolvedMessage = $message;

    if (! $resolvedMessage) {
        foreach ($sessionAlerts as $key => $val) {
            if (! empty($val)) {
                $resolvedType = $key === 'status' ? 'info' : $key;
                $resolvedMessage = $val;
                break;
            }
        }
    }

    $resolvedType = $resolvedType ?: 'info';

    $styleClasses = match ($resolvedType) {
        'success' => 'border-primary/25 bg-soft-emerald text-on-soft-emerald',
        'error' => 'border-danger/25 bg-rose-50 text-danger',
        'warning' => 'border-accent/45 bg-soft-gold text-on-soft-gold',
        default => 'border-teal-badge/25 bg-teal-50 text-teal-badge',
    };

    $iconColor = match ($resolvedType) {
        'success' => 'text-primary',
        'error' => 'text-danger',
        'warning' => 'text-amber-700',
        default => 'text-teal-badge',
    };
@endphp

@if ($resolvedMessage)
    <div
        x-data="uiaFlash(@js($autoDismiss), @js($timeout))"
        x-show="show"
        x-transition:enter="transition ease-surface-enter duration-surface-enter"
        x-transition:enter-start="opacity-0 -translate-y-1"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-state-change duration-state-change"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0 -translate-y-1"
        role="alert"
        {{ $attributes->merge(['class' => "flex items-start gap-3 rounded-md border px-4 py-3 text-body-sm shadow-card {$styleClasses}"]) }}
    >
        <span class="mt-0.5 shrink-0 {{ $iconColor }}" aria-hidden="true">
            @if ($resolvedType === 'success')
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            @elseif ($resolvedType === 'error')
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z" />
                </svg>
            @elseif ($resolvedType === 'warning')
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            @else
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m11.25 11.25.041-.02a.75.75 0 0 1 1.063.852l-.708 2.836a.75.75 0 0 0 1.063.853l.041-.021M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9-3.75h.008v.008H12V8.25Z" />
                </svg>
            @endif
        </span>

        <p class="flex-1 font-medium leading-relaxed">{{ $resolvedMessage }}</p>

        <button
            type="button"
            @click="close()"
            aria-label="Tutup notifikasi"
            class="shrink-0 rounded p-0.5 opacity-70 transition-opacity hover:opacity-100 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-current"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>
@endif
