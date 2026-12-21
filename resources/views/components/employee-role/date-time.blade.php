@props(['id', 'label', 'value'])

<div class="form-group group flex gap-4">
    <label for="{{ $id }}" class="label">
        {{ $label }}
    </label>

    <div class="datepicker-wrapper min-w-0 flex-1">
        <input
            id="{{ $id }}"
            name="{{ $id }}"
            type="text"
            class="input with-leading-icon"
            value="{{ formatDisplayDate($value) ?: '-' }}"
            disabled
        />
    </div>

    <div class="relative w-20">
        @icon('clock-outline', 'svg-input left-0')
        <input
            type="text"
            class="input"
            aria-label="{{ $label }} ({{ __('forms.time') }})"
            value="{{ formatDisplayDateTime($value, 'H:i') ?: '-' }}"
            disabled
        />
    </div>
</div>
