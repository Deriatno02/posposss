<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kasir - {{ $title ?? 'Page' }}</title>

    {{-- ================================ --}}
    {{--  BAGIAN STYLING / CSS YANG DIPAKAI --}}
    {{-- ================================ --}}

    {{-- File CSS utama dari template Mazer --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app.css') }}">

    {{-- CSS Mode Gelap (Dark Mode) --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">

    {{-- Fontawesome untuk icon-icon --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/extensions/@fortawesome/fontawesome-free/css/all.min.css') }}">

    {{-- Mengaktifkan style untuk komponen Livewire --}}
    @livewireStyles
</head>

<body>

    <div id="app">

        {{-- Sidebar hanya ditampilkan jika user sudah login --}}
        @auth
        <div id="sidebar">
            {{-- Memanggil file sidebar yang ada di folder layouts/partials --}}
            @include('layouts.partials.sidebar')
        </div>
        @endauth


        <div id="main">

            {{-- Bagian Header --}}
            <header class="mb-3">

                {{-- Jika user belum login (guest) --}}
                @guest
                <div class="d-flex justify-content-between align-items-center">

                    {{-- Tombol menu untuk tampilan mobile --}}
                    <a href="#" class="burger-btn d-block d-xl-none">
                        <i class="bi bi-justify fs-3"></i>
                    </a>

                    {{-- Tombol menuju halaman login --}}
                    <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
                </div>

                @else
                {{-- Jika sudah login, hanya tampilkan tombol burger --}}
                <a href="#" class="burger-btn d-block d-xl-none">
                    <i class="bi bi-justify fs-3"></i>
                </a>
                @endguest
            </header>


            {{-- ================================ --}}
            {{--     SLOT TEMPAT KONTEN LIVEWIRE   --}}
            {{-- ================================ --}}
            {{ $slot }}
        </div>

    </div>

    {{-- ================================ --}}
    {{--        BAGIAN SCRIPT / JS         --}}
    {{-- ================================ --}}

    {{-- Icon dari Fontawesome --}}
    <script src="{{ asset('mazer/assets/extensions/@fortawesome/fontawesome-free/js/all.min.js') }}"></script>

    {{-- Script untuk mengatur tema (dark/light mode) --}}
    <script src="{{ asset('mazer/assets/static/js/initTheme.js') }}"></script>

    {{-- File JS utama dari template Mazer --}}
    <script src="{{ asset('mazer/assets/compiled/js/app.js') }}"></script>

    {{-- Toggle dark mode --}}
    <script src="{{ asset('mazer/assets/static/js/components/dark.js') }}"></script>

    {{-- Library Perfect Scrollbar untuk sidebar --}}
    <script src="{{ asset('mazer/assets/extensions/perfect-scrollbar/perfect-scrollbar.min.js') }}"></script>

    {{-- SweetAlert2 untuk notifikasi --}}
    <script src="{{ asset('mazer/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>

    {{-- Mengaktifkan script Livewire --}}
    @livewireScripts

</body>

{{-- ========================================= --}}
{{--       NOTIFIKASI SWEETALERT2 (FLASH)       --}}
{{-- ========================================= --}}

{{-- Notifikasi success --}}
@if (session('success'))
    <script>
        Swal.fire({
            position: "top",
            title: "{{ session('success') }}",
            icon: "success",
            showConfirmButton: false,
            toast: true,
            timer: 2500,
        });
    </script>
@endif

{{-- Notifikasi error --}}
@if (session('error'))
    <script>
        Swal.fire({
            position: "top",
            title: "{{ session('error') }}",
            icon: "error",   // seharusnya error, bukan success
            showConfirmButton: false,
            toast: true,
            timer: 2500,
        });
    </script>
@endif

{{-- Notifikasi info --}}
@if (session('info'))
    <script>
        Swal.fire({
            position: "top-end",
            title: "{{ session('info') }}",
            icon: "info",
            showConfirmButton: false,
            toast: true,
            timer: 2500,
        });
    </script>
@endif


{{-- ========================================= --}}
{{--   FUNGSI KONFIRMASI HAPUS (DIPANGGIL JS)  --}}
{{-- ========================================= --}}
<script>
    function konfirmasiHapus(id) {
        Swal.fire({
            title: 'Apakah anda yakin?',
            text: "Anda tidak akan bisa mengembalikannya!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Ya, Hapus'
        }).then((result) => {

            // Jika user mengeklik "Ya"
            if (result.isConfirmed) {

                // Mengirim event ke Livewire
                // agar function hapus() di component dipanggil
                Livewire.dispatch('hapus', { id: id });
            }
        });
    }
</script>

</html>
