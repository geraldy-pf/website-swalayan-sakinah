@php
    $options = $options ?? [];
    $value = $value ?? '';
    $label = $label ?? '';
    $compact = $compact ?? false;
    $selectedOption = collect($options)->firstWhere('value', $value) ?? ($options[0] ?? ['value' => '', 'label' => 'Pilih']);
@endphp

<div
    class="custom-select {{ $compact ? 'custom-select--compact' : '' }}"
    data-custom-select
    data-select-id="{{ $id }}"
    data-value="{{ $selectedOption['value'] }}"
>
    <input type="hidden" name="{{ $name }}" value="{{ $selectedOption['value'] }}" data-custom-select-input>

    <button
        type="button"
        class="custom-select__trigger"
        id="{{ $id }}"
        aria-haspopup="listbox"
        aria-expanded="false"
        @if ($label) aria-label="{{ $label }}" @endif
        data-custom-select-trigger
    >
        <span class="custom-select__value" data-custom-select-label>{{ $selectedOption['label'] }}</span>
        <svg class="custom-select__chevron" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="m6 9 6 6 6-6"/>
        </svg>
    </button>

    <ul class="custom-select__menu" role="listbox" aria-labelledby="{{ $id }}" data-custom-select-menu hidden>
        @foreach ($options as $option)
            @php $isSelected = $option['value'] === $selectedOption['value']; @endphp
            <li
                role="option"
                class="custom-select__option {{ $isSelected ? 'is-selected' : '' }}"
                data-value="{{ $option['value'] }}"
                data-label="{{ $option['label'] }}"
                aria-selected="{{ $isSelected ? 'true' : 'false' }}"
                tabindex="-1"
            >
                <span class="custom-select__option-text">{{ $option['label'] }}</span>
                <svg class="custom-select__check" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="20 6 9 17 4 12"/>
                </svg>
            </li>
        @endforeach
    </ul>
</div>
