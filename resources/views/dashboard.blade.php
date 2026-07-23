<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-2">
            <span class="text-2xl">❄️</span>
            <h2 class="font-semibold text-xl text-base-content leading-tight">Dashboard</h2>
        </div>
    </x-slot>

    <div class="space-y-6">
        <!-- Hero -->
        <div class="rounded-2xl bg-gradient-to-br from-info/15 via-base-100 to-primary/10 border border-base-300/60 p-8 relative overflow-hidden">
            <div class="absolute -top-8 -right-4 text-9xl opacity-10 select-none">❄️</div>
            <div class="absolute bottom-2 left-1/3 text-4xl opacity-10 select-none">❄️</div>
            <p class="text-sm text-base-content/60">Selamat datang kembali,</p>
            <h1 class="text-3xl font-bold mt-1">{{ Auth::user()->name }} 👋</h1>
            <p class="mt-2 text-base-content/70 max-w-xl">
                Kelola user, role, permission, dan menu sistem Aventio dari satu tempat yang hangat
                di tengah musim dingin.
            </p>
        </div>

        <!-- Stats -->
        <div class="stats shadow w-full bg-base-100 border border-base-300/60 stats-vertical sm:stats-horizontal">
            <div class="stat">
                <div class="stat-figure text-primary">
                    <x-menu-icon icon="master-user" class="w-8 h-8" />
                </div>
                <div class="stat-title">Total User</div>
                <div class="stat-value text-primary">{{ $totalUsers }}</div>
                <div class="stat-desc">Pengguna terdaftar di sistem</div>
            </div>

            <div class="stat">
                <div class="stat-figure text-info">
                    <x-menu-icon icon="master-role" class="w-8 h-8" />
                </div>
                <div class="stat-title">Total Role</div>
                <div class="stat-value text-info">{{ $totalRoles }}</div>
                <div class="stat-desc">Role akses yang tersedia</div>
            </div>

            <div class="stat">
                <div class="stat-figure text-secondary">
                    <x-menu-icon icon="master-permission" class="w-8 h-8" />
                </div>
                <div class="stat-title">Total Permission</div>
                <div class="stat-value text-secondary">{{ $totalPermissions }}</div>
                <div class="stat-desc">Hak akses granular</div>
            </div>
        </div>

        <!-- Quick links -->
        <div>
            <h3 class="text-sm font-semibold text-base-content/60 uppercase tracking-wide mb-3">Akses Cepat</h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('master-user.index') }}"
                   class="card bg-base-100 border border-base-300/60 hover:border-primary hover:shadow-lg transition-all">
                    <div class="card-body p-5">
                        <div class="w-11 h-11 rounded-xl bg-primary/10 text-primary flex items-center justify-center mb-2">
                            <x-menu-icon icon="master-user" />
                        </div>
                        <h4 class="card-title text-base">Master User</h4>
                        <p class="text-sm text-base-content/60">Kelola akun pengguna sistem</p>
                    </div>
                </a>

                <a href="{{ route('master-role.index') }}"
                   class="card bg-base-100 border border-base-300/60 hover:border-info hover:shadow-lg transition-all">
                    <div class="card-body p-5">
                        <div class="w-11 h-11 rounded-xl bg-info/10 text-info flex items-center justify-center mb-2">
                            <x-menu-icon icon="master-role" />
                        </div>
                        <h4 class="card-title text-base">Master Role</h4>
                        <p class="text-sm text-base-content/60">Atur role & permission-nya</p>
                    </div>
                </a>

                <a href="{{ route('master-permission.index') }}"
                   class="card bg-base-100 border border-base-300/60 hover:border-secondary hover:shadow-lg transition-all">
                    <div class="card-body p-5">
                        <div class="w-11 h-11 rounded-xl bg-secondary/10 text-secondary flex items-center justify-center mb-2">
                            <x-menu-icon icon="master-permission" />
                        </div>
                        <h4 class="card-title text-base">Master Permission</h4>
                        <p class="text-sm text-base-content/60">Kelola daftar permission</p>
                    </div>
                </a>

                <a href="{{ route('master-menu-sidebar.index') }}"
                   class="card bg-base-100 border border-base-300/60 hover:border-accent hover:shadow-lg transition-all">
                    <div class="card-body p-5">
                        <div class="w-11 h-11 rounded-xl bg-accent/10 text-accent flex items-center justify-center mb-2">
                            <x-menu-icon icon="master-menu-sidebar" />
                        </div>
                        <h4 class="card-title text-base">Menu Sidebar</h4>
                        <p class="text-sm text-base-content/60">Atur menu navigasi dinamis</p>
                    </div>
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
