@props(['status'])

@if ($status)
    <div role="status" {{ $attributes->merge(['class' => 'alert-banner success']) }}>
        {{ $status }}
    </div>
@endif
