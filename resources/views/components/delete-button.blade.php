@props([
    'action',
    'id' => 'delete-form-' . uniqid(),
    'title' => 'Hapus data ini?',
    'message' => 'Tindakan ini tidak dapat dibatalkan.',
    'confirmText' => 'Ya, hapus',
])

<form method="POST" action="{{ $action }}" id="{{ $id }}" class="hidden">
    @csrf
    @method('DELETE')
</form>

<button
    type="button"
    {{ $attributes->merge(['class' => 'btn btn-ghost btn-xs text-error hover:bg-error/10']) }}
    x-data
    x-on:click="$dispatch('confirm-action', {
        formId: @js($id),
        title: @js($title),
        message: @js($message),
        confirmText: @js($confirmText),
        variant: 'error',
    })"
>
    {{ $slot->isEmpty() ? 'Hapus' : $slot }}
</button>
