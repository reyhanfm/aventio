<div class="navbar bg-base-100 border-b border-base-300/60 sticky top-0 z-30 min-h-16 gap-2">
    <div class="flex-none lg:hidden">
        <label for="app-drawer" class="btn btn-square btn-ghost" aria-label="Buka menu">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </label>
    </div>

    <div class="flex-1">
        <span class="hidden lg:inline-flex items-center gap-2 text-base-content/70">
            <span class="badge badge-info badge-sm">❄</span>
            <span>Selamat datang kembali, <span class="font-semibold text-base-content">{{ Auth::user()->name }}</span></span>
        </span>
    </div>

    <div class="flex-none">
        <div class="dropdown dropdown-end">
            <div tabindex="0" role="button" class="btn btn-ghost btn-circle avatar placeholder">
                <div class="bg-primary text-primary-content rounded-full w-10">
                    <span class="text-sm font-semibold">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                </div>
            </div>
            <ul tabindex="0" class="menu menu-sm dropdown-content bg-base-100 rounded-box z-[1] mt-3 w-56 p-2 shadow-lg border border-base-300/60">
                <li class="menu-title">
                    <span>{{ Auth::user()->name }}</span>
                    <span class="text-xs font-normal text-base-content/50">{{ '@' . Auth::user()->username }}</span>
                </li>
                <li>
                    <a href="{{ route('profile.edit') }}">
                        <x-menu-icon icon="master-user" class="w-4 h-4" />
                        {{ __('Profile') }}
                    </a>
                </li>
                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="w-full flex items-center gap-2 text-error">
                            <x-menu-icon icon="logout" class="w-4 h-4" />
                            {{ __('Log Out') }}
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
