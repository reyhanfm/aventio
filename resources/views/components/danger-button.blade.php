<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-error text-white gap-2']) }}>
    {{ $slot }}
</button>
