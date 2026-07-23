<div class="navbar bg-base-100/80 backdrop-blur-md border-b border-base-300/60 sticky top-0 z-30 min-h-16 gap-2 px-4 sm:px-6 lg:px-8">
    <div class="flex-none lg:hidden">
        <label
            for="app-drawer"
            class="w-10 h-10 rounded-xl flex items-center justify-center text-base-content/60 hover:bg-base-200 transition-colors cursor-pointer"
            aria-label="Buka menu"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </label>
    </div>

    <div class="flex-1 min-w-0">
        <div class="hidden lg:inline-flex items-center gap-2.5 rounded-full bg-base-200/70 pl-1.5 pr-4 py-1.5">
            <span class="w-7 h-7 rounded-full bg-gradient-to-br from-primary to-info flex items-center justify-center text-sm shrink-0">❄</span>
            <span class="text-sm text-base-content/60 truncate">
                Selamat datang kembali, <span class="font-semibold text-base-content">{{ Auth::user()->name }}</span>
            </span>
        </div>
    </div>

    <div class="flex-none">
        <div class="dropdown dropdown-end">
            <div
                tabindex="0"
                role="button"
                class="flex items-center gap-2.5 rounded-full pl-1.5 pr-3 py-1.5 hover:bg-base-200 transition-colors cursor-pointer"
            >
                <div class="w-9 h-9 rounded-full bg-gradient-to-br from-primary to-info text-primary-content flex items-center justify-center shrink-0 ring-2 ring-base-100 shadow-sm">
                    <span class="text-sm font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-sm font-semibold text-base-content">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-base-content/40">{{ '@' . Auth::user()->username }}</p>
                </div>
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="hidden sm:block w-3.5 h-3.5 text-base-content/40">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </div>

            <ul tabindex="0" class="dropdown-content z-[1] mt-3 w-64 p-2 rounded-2xl bg-base-100 shadow-xl border border-base-300/60">
                <li class="px-3 py-2.5 mb-1 border-b border-base-300/60">
                    <p class="text-sm font-semibold text-base-content leading-tight">{{ Auth::user()->name }}</p>
                    <p class="text-xs text-base-content/40 mt-0.5">{{ '@' . Auth::user()->username }}</p>
                </li>
                <li>
                    <a
                        href="{{ route('profile.edit') }}"
                        class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-base-content hover:bg-base-200 transition-colors"
                    >
                        <span class="w-8 h-8 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            <x-menu-icon icon="master-user" class="w-4 h-4" />
                        </span>
                        {{ __('Profile') }}
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button
                            type="submit"
                            class="w-full flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-error hover:bg-error/10 transition-colors"
                        >
                            <span class="w-8 h-8 rounded-lg bg-error/10 text-error flex items-center justify-center shrink-0">
                                <x-menu-icon icon="logout" class="w-4 h-4" />
                            </span>
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
