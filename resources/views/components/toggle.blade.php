@props([
    'name' => 'is_active',
    'checked' => false,
    'label' => null,
    'id' => null,
    'disabled' => false,
    'autoSubmit' => false,
])

@php
    $inputId = $id ?? ($name . '-' . \Illuminate\Support\Str::random(6));
    $isChecked = (bool) old($name, $checked);
@endphp

<div
    x-data="uiaToggle({ checked: @js($isChecked), autoSubmit: @js($autoSubmit) })"
    {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5']) }}
>
    <input type="hidden" name="{{ $name }}" value="0">
    <input
        id="{{ $inputId }}"
        type="checkbox"
        name="{{ $name }}"
        value="1"
        x-model="checked"
        class="sr-only"
        @disabled($disabled)
    >

    <button
        type="button"
        role="switch"
        :aria-checked="checked.toString()"
        @click="if (!@js($disabled)) toggle()"
        @disabled($disabled)
        :class="checked ? 'bg-primary' : 'bg-slate-200'"
        class="relative inline-flex h-6 w-11 shrink-0 cursor-pointer items-center rounded-full border-2 border-transparent transition-colors ease-state-change focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-accent focus-visible:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
    >
        <span
            aria-hidden="true"
            :class="checked ? 'translate-x-5' : 'translate-x-0'"
            class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow-sm transition-transform ease-state-change"
        ></span>
    </button>

    @if ($label)
        <label for="{{ $inputId }}" class="cursor-pointer select-none font-label text-label-md text-on-surface">
            {{ $label }}
        </label>
    @endif
</div>
