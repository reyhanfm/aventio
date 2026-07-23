@props(['value'])

<label {{ $attributes->merge(['class' => 'label']) }}>
    <span class="label-text font-medium text-base-content/80">{{ $value ?? $slot }}</span>
</label>
