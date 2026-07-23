@props(['messages'])

@if ($messages)
    <ul {{ $attributes->merge(['class' => 'text-sm text-error space-y-0.5 mt-1']) }}>
        @foreach ((array) $messages as $message)
            <li class="flex items-start gap-1">
                <span>{{ $message }}</span>
            </li>
        @endforeach
    </ul>
@endif
