<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-rust']) }}>
    {{ $slot }}
</button>
