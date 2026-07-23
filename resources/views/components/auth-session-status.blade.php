@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'alert alert-success bg-success/10 border border-success/30 text-success text-sm']) }}>
        {{ $status }}
    </div>
@endif
