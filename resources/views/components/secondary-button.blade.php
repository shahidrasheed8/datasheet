<button {{ $attributes->merge(['type' => 'button', 'class' => 'btn-plain']) }}>
    {{ $slot }}
</button>
