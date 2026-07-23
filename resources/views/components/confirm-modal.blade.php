{{--
    Modal konfirmasi global & reusable. Cukup include sekali di layout.
    Untuk memicunya dari mana saja (link, button, dsb), dispatch event:

        x-on:click="$dispatch('confirm-action', {
            formId: 'delete-form-1',   // id <form> yang akan disubmit jika dikonfirmasi
            title: 'Hapus user ini?',
            message: 'Tindakan ini tidak dapat dibatalkan.',
            confirmText: 'Ya, hapus',
            variant: 'error',          // error | warning | info
        })"

    Atau pakai komponen siap pakai <x-delete-button> di bawah.
--}}
<div
    x-data="{
        show: false,
        title: 'Konfirmasi',
        message: 'Apakah anda yakin?',
        confirmText: 'Ya, lanjutkan',
        cancelText: 'Batal',
        variant: 'error',
        formEl: null,
        loading: false,
        open(detail) {
            this.title = detail.title ?? 'Konfirmasi';
            this.message = detail.message ?? 'Apakah anda yakin?';
            this.confirmText = detail.confirmText ?? 'Ya, lanjutkan';
            this.cancelText = detail.cancelText ?? 'Batal';
            this.variant = detail.variant ?? 'error';
            this.formEl = detail.formId ? document.getElementById(detail.formId) : null;
            this.loading = false;
            this.show = true;
        },
        confirm() {
            if (! this.formEl) { this.show = false; return; }
            this.loading = true;
            this.formEl.submit();
        },
    }"
    x-on:confirm-action.window="open($event.detail)"
    x-on:keydown.escape.window="show = false"
    x-show="show"
    x-cloak
    class="fixed inset-0 z-[90] flex items-center justify-center px-4"
>
    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="fixed inset-0 bg-black/50 backdrop-blur-sm"
        x-on:click="show = false"
    ></div>

    <div
        x-show="show"
        x-transition:enter="ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95 translate-y-2"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="relative bg-base-100 rounded-2xl shadow-2xl border border-base-300/60 w-full max-w-sm p-6"
    >
        <div class="flex items-start gap-4">
            <div
                class="w-11 h-11 rounded-full flex items-center justify-center shrink-0"
                :class="{
                    'bg-error/10 text-error': variant === 'error',
                    'bg-warning/10 text-warning': variant === 'warning',
                    'bg-info/10 text-info': variant === 'info',
                }"
            >
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" class="w-6 h-6">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
                </svg>
            </div>
            <div class="flex-1 pt-1">
                <h3 class="font-semibold text-base-content" x-text="title"></h3>
                <p class="text-sm text-base-content/60 mt-1" x-text="message"></p>
            </div>
        </div>

        <div class="flex justify-end gap-2.5 mt-6">
            <button
                type="button"
                class="inline-flex items-center justify-center rounded-full px-5 py-2.5 text-sm font-semibold bg-gray-100 text-gray-600 hover:bg-gray-200 transition-colors"
                x-on:click="show = false"
                x-text="cancelText"
            ></button>
            <button
                type="button"
                class="inline-flex items-center justify-center gap-2 rounded-full px-5 py-2.5 text-sm font-semibold text-white shadow-lg transition-all hover:-translate-y-0.5 active:translate-y-0 disabled:opacity-60 disabled:pointer-events-none disabled:translate-y-0"
                :class="{
                    'bg-red-600 hover:bg-red-700 shadow-red-600/30': variant === 'error',
                    'bg-amber-500 hover:bg-amber-600 shadow-amber-500/30': variant === 'warning',
                    'bg-blue-600 hover:bg-blue-700 shadow-blue-600/30': variant === 'info',
                }"
                :disabled="loading"
                x-on:click="confirm()"
            >
                <span x-show="loading" class="loading loading-spinner loading-xs"></span>
                <span x-text="confirmText"></span>
            </button>
        </div>
    </div>
</div>
