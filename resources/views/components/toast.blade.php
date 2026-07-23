{{--
    Toast notifikasi global. Sudah otomatis membaca flash session
    (success, error, warning, status) dan pesan validasi umum ($errors->default).
    Untuk memicu toast dari Alpine/JS lain di halaman manapun, cukup:
        window.dispatchEvent(new CustomEvent('toast', { detail: { type: 'success', message: 'Tersimpan!' } }))
--}}
@php
    $initialFlashes = collect([
        'success' => session('success'),
        'error' => session('error'),
        'warning' => session('warning'),
        'info' => session('status') && ! in_array(session('status'), ['profile-updated', 'password-updated']) ? session('status') : null,
    ])->filter()->values();
@endphp

<div
    x-data="{
        toasts: [],
        icons: {
            success: 'M4.5 12.75l6 6 9-13.5',
            error: 'M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
            warning: 'M12 9v3.75m0 3.75h.008v.008H12v-.008zM10.29 3.86l-8.18 14.18A2 2 0 004 21h16a2 2 0 001.89-2.96L13.71 3.86a2 2 0 00-3.42 0z',
            info: 'M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z',
        },
        push(type, message) {
            if (! message) return;
            const id = Date.now() + Math.random();
            this.toasts.push({ id, type, message });
            setTimeout(() => this.remove(id), 5000);
        },
        remove(id) {
            this.toasts = this.toasts.filter(t => t.id !== id);
        },
    }"
    x-init="
        @foreach ($initialFlashes as $type => $message)
            push('{{ $type }}', @js($message));
        @endforeach
    "
    x-on:toast.window="push($event.detail.type ?? 'info', $event.detail.message)"
    class="toast toast-top toast-end z-[100] w-80 max-w-[92vw]"
>
    <template x-for="toast in toasts" :key="toast.id">
        <div
            x-show="true"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 -translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 -translate-y-2"
            class="alert shadow-lg border items-start gap-3"
            :class="{
                'bg-success/10 border-success/30 text-success-content': toast.type === 'success',
                'bg-error/10 border-error/30 text-error-content': toast.type === 'error',
                'bg-warning/10 border-warning/30 text-warning-content': toast.type === 'warning',
                'bg-info/10 border-info/30 text-info-content': toast.type === 'info',
            }"
        >
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                 class="w-5 h-5 mt-0.5 shrink-0"
                 :class="{
                     'stroke-success': toast.type === 'success',
                     'stroke-error': toast.type === 'error',
                     'stroke-warning': toast.type === 'warning',
                     'stroke-info': toast.type === 'info',
                 }">
                <path stroke-linecap="round" stroke-linejoin="round" :d="icons[toast.type] ?? icons.info" />
            </svg>
            <span class="text-sm leading-snug" x-text="toast.message"></span>
            <button type="button" class="btn btn-ghost btn-xs btn-circle ml-auto" x-on:click="remove(toast.id)" aria-label="Tutup notifikasi">
                ✕
            </button>
        </div>
    </template>
</div>
