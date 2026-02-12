<nav x-data="{ open: false }" class="fixed top-0 left-0 right-0 bg-white border-b border-gray-100 z-50 shadow-md">
    <!-- Primary Navigation Menu / Navigasi Utama -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex ">
                
                <!-- Logo Aplikasi -->
                <div class="shrink-0 flex items-center">
                    
                    <!-- Jika user memiliki permission manage-system (admin) -->
                    @can('manage-system')
                        <a href="{{ route('admin.dashboard') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        </a>

                    <!-- Jika user memiliki permission view-dosen-dashboard -->
                    @elseif (Auth::user()->can('view-dosen-dashboard'))
                        <a href="{{ route('dosen.dashboard') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        </a>

                    <!-- Jika bukan admin atau dosen -->
                    @else
                        <a href="{{ route('dashboard') }}">
                            <x-application-logo class="block h-9 w-auto fill-current text-gray-800" />
                        </a>
                    @endcan
                </div>

                <!-- Navigation Links / Menu Navigasi -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    @php
                        // Menentukan route dashboard sesuai permission user
                        if(auth()->user()->can('manage-system')) {
                            $dashboardRoute = route('admin.dashboard');
                            $isActive = request()->routeIs('admin.dashboard');
                        } elseif(auth()->user()->can('view-dosen-dashboard')) {
                            $dashboardRoute = route('dosen.dashboard');
                            $isActive = request()->routeIs('dosen.dashboard');
                        } else {
                            $dashboardRoute = route('dashboard');
                            $isActive = request()->routeIs('dashboard');
                        }
                    @endphp

                    <!-- Link Dashboard -->
                    <x-nav-link :href="$dashboardRoute" :active="$isActive">
                        {{ __('Dashboard') }}
                    </x-nav-link>

                    <!-- Menu Matakuliah (hanya muncul jika punya permission view-matakuliah) -->
                    @can('view-matakuliah')
                    <x-nav-link :href="route('matakuliah.index')" :active="request()->routeIs('absensi.index', 'absensi.show', 'absensi.scan')">
                        {{ __('Matakuliah') }}
                    </x-nav-link>
                    @endcan

                    <!-- Menu khusus admin -->
                    @can('manage-system')

                    <!-- Menu Permission -->
                    <x-nav-link :href="route('admin.permissions.index')" :active="request()->routeIs('admin.permissions.*')">
                        {{ __('Permission') }}
                    </x-nav-link>

                    <!-- Menu Roles -->
                    <x-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                        {{ __('Roles') }}
                    </x-nav-link>

                    <!-- Menu Kelas -->
                    <x-nav-link :href="route('admin.kelas.index')" :active="request()->routeIs('admin.kelas.*')">
                        {{ __('Kelas') }}
                    </x-nav-link>

                    @endcan
                    
                </div>
            </div>

            <!-- Settings Dropdown / Dropdown Pengaturan -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">

                    <!-- Trigger tombol dropdown -->
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            
                            <!-- Menampilkan nama user -->
                            <div>{{ Auth::user()->name }}</div>

                            <!-- Icon panah dropdown -->
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <!-- Isi dropdown -->
                    <x-slot name="content">

                        <!-- Link ke halaman profile -->
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Form Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <!-- Tombol Logout -->
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger Button (untuk tampilan mobile) -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">

                        <!-- Icon menu (3 garis) -->
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />

                        <!-- Icon close (X) -->
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu (Menu versi mobile) -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">

            @php
                // Menentukan route dashboard untuk tampilan mobile
                if(auth()->user()->can('manage-system')) {
                    $r = route('admin.dashboard'); $a = request()->routeIs('admin.dashboard');
                } elseif(auth()->user()->can('view-dosen-dashboard')) {
                    $r = route('dosen.dashboard'); $a = request()->routeIs('dosen.dashboard');
                } else {
                    $r = route('dashboard'); $a = request()->routeIs('dashboard');
                }
            @endphp

            <!-- Link Dashboard -->
            <x-responsive-nav-link :href="$r" :active="$a">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>

            <!-- Menu khusus admin (mobile) -->
            @can('manage-system')
            <x-responsive-nav-link :href="route('admin.permissions.index')" :active="request()->routeIs('admin.permissions.*')">
                {{ __('Permission') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.roles.index')" :active="request()->routeIs('admin.roles.*')">
                {{ __('Roles') }}
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('admin.kelas.index')" :active="request()->routeIs('admin.kelas.*')">
                {{ __('Kelas') }}
            </x-responsive-nav-link>
            @endcan
        </div>

        <!-- Bagian informasi user & logout (mobile) -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">

                <!-- Nama user -->
                <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>

                <!-- Email user -->
                <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">

                <!-- Link Profile -->
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Form Logout -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>