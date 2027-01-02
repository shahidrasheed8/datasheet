@props(['name', 'label', 'type' => 'text', 'options' => null])

<div {{ $attributes->only('class')->merge(['class' => 'field']) }}>
    <label for="{{ $name }}" class="field-label">{{ $label }}</label>
    @if ($options !== null)
        <select name="{{ $name }}" id="{{ $name }}" @class(['wb-input', 'invalid' => $errors->has($name)])>
            <option value="">{{ __('Sélection') }}</option>
            @foreach ($options as $value => $text)
                <option value="{{ $value }}" @selected((string) old($name) === (string) $value)>{{ $text }}</option>
            @endforeach
        </select>
    @else
        <input name="{{ $name }}" id="{{ $name }}" type="{{ $type }}" value="{{ old($name) }}" {{ $attributes->except('class') }} @class(['wb-input', 'invalid' => $errors->has($name)])>
    @endif
    @error($name)
        <div class="field-error">{{ $message }}</div>
    @enderror
</div>
