<div class="sidebar-wrapper active">

    <div class="sidebar-header position-relative">
        <div class="d-flex justify-content-between align-items-center">

            <div class="logo">
                {{-- Bagian logo atau foto profil pengguna --}}

                @auth
                    @php
                        // Ambil data user yang sedang login
                        $user = auth()->user();

                        // Jika user punya foto profil, tampilkan foto profilnya
                        // Jika tidak, gunakan foto default
                        $profilePhoto = $user->profile_photo_path 
                            ? asset($user->profile_photo_path) 
                            : asset('mazer/assets/static/images/faces/deri.jpg');
                    @endphp

                    {{-- Klik foto profil akan menuju halaman profile --}}
                    <a href="{{ route('user.profile') }}">
                        <img src="{{ $profilePhoto }}?v={{ time() }}" 
                             wire:poll.visible.1000ms 
                             class="rounded" 
                             alt="Foto Profil"
                             style="width: 80px; height: auto;">
                    </a>

                @else
                    {{-- Jika belum login, tampilkan foto default --}}
                    <img src="{{ asset('mazer/assets/static/images/faces/deri.jpg') }}" 
                         class="rounded" 
                         alt="Logo"
                         style="width: 80px; height: auto;">
                @endauth
            </div>

            {{-- Tombol untuk ganti tema Light/Dark --}}
            <div class="theme-toggle d-flex gap-2 align-items-center mt-2">

                {{-- Icon matahari/bulan --}}
                <svg ...> ... </svg>

                {{-- Switch toggle tema --}}
                <div class="form-check form-switch fs-6">
                    <input class="form-check-input me-0" 
                           type="checkbox" 
                           id="toggle-dark" 
                           style="cursor: pointer">
                    <label class="form-check-label"></label>
                </div>

                {{-- Icon tambahan --}}
                <svg ...> ... </svg>

            </div>

            <div class="sidebar-toggler x">
                {{-- Tombol untuk menutup sidebar pada tampilan mobile --}}
                <a href="#" class="sidebar-hide d-xl-none d-block">
                    <i class="bi bi-x bi-middle"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="sidebar-menu">
        <ul class="menu">

            <li class="sidebar-title">Menu</li>

            {{-- Contoh item menu: Dashboard
                 Jika route saat ini adalah 'dashboard', maka tambahkan class 'active'
            --}}
            <li class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <a href="#" class='sidebar-link'>
                    <i class="bi bi-grid-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            {{-- Menu khusus ADMIN --}}
            @auth
                @if (auth()->user()->role == 'admin')

                    {{-- Menu dropdown 'Manajemen' --}}
                    <li class="sidebar-item has-sub 
                        {{ request()->routeIs('produk.*') || request()->routeIs('kategori.*') || request()->routeIs('kasir.*') ? 'active' : '' }}">
                        
                        <a href="#" class='sidebar-link'>
                            <i class="bi bi-stack"></i>
                            <span>Manajemen</span>
                        </a>

                        <ul class="submenu">
                            <li class="submenu-item {{ request()->routeIs('produk.*') ? 'active' : '' }}">
                                <a href="{{ Route('produk.index') }}" wire:navigate class="submenu-link">Produk</a>
                            </li>

                            <li class="submenu-item {{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                                <a href="{{ Route('kategori.index') }}" wire:navigate class="submenu-link">Kategori</a>
                            </li>

                            <li class="submenu-item {{ request()->routeIs('kasir.*') ? 'active' : '' }}">
                                <a href="{{ Route('kasir.index') }}" wire:navigate class="submenu-link">Kasir</a>
                            </li>
                        </ul>
                    </li>

                @endif
            @endauth

            {{-- Menu khusus KASIR & CUSTOMER --}}
            @auth
                {{-- Jika role kasir --}}
                @if (auth()->user()->role == 'kasir')
                    <li class="sidebar-item {{ request()->routeIs('transaksi') ? 'active' : '' }}">
                        <a href="{{ Route('transaksi') }}" class='sidebar-link' wire:navigate>
                            <i class="bi bi-cash-stack"></i>
                            <span>Transaksi</span>
                        </a>
                    </li>

                {{-- Jika role customer --}}
                @elseif (auth()->user()->role == 'customer')
                    <li class="sidebar-item {{ request()->routeIs('customer.dashboard') ? 'active' : '' }}">
                        <a href="{{ Route('customer.dashboard') }}" class='sidebar-link' wire:navigate>
                            <i class="bi bi-house-door"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('customer.order') ? 'active' : '' }}">
                        <a href="{{ Route('customer.order') }}" class='sidebar-link' wire:navigate>
                            <i class="bi bi-cart-plus"></i>
                            <span>Pesan Online</span>
                        </a>
                    </li>

                    <li class="sidebar-item {{ request()->routeIs('customer.history') ? 'active' : '' }}">
                        <a href="{{ Route('customer.history') }}" class='sidebar-link' wire:navigate>
                            <i class="bi bi-clock-history"></i>
                            <span>Riwayat Pesanan</span>
                        </a>
                    </li>
                @endif
            @endauth

            {{-- Menu riwayat transaksi umum --}}
            <li class="sidebar-item {{ request()->routeIs('riwayat.transaksi') ? 'active' : '' }}">
                <a href="{{ Route('riwayat.transaksi') }}" class='sidebar-link' wire:navigate>
                    <i class="bi bi-clock-history"></i>
                    <span>Riwayat Transaksi</span>
                </a>
            </li>

            {{-- Menu Profil User --}}
            <li class="sidebar-item {{ request()->routeIs('user.profile') ? 'active' : '' }}">
                <a href="{{ route('user.profile') }}" class='sidebar-link' wire:navigate>
                    <i class="bi bi-person"></i>
                    <span>Profil</span>
                </a>
            </li>

            {{-- Tombol Logout dari Livewire --}}
            @livewire('auth.logout')
        </ul>
    </div>

</div>
