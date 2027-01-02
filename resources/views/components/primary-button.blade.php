<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn-amber']) }}>
    {{ $slot }}
</button>
