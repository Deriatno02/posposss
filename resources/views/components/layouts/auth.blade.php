<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Warmindo - {{ $title ?? 'Page' }}</title>
    {{-- 
        Bagian <title> untuk judul halaman.
        Jika variabel $title dikirim dari komponen Livewire, judul akan ditampilkan.
        Jika tidak ada, maka 'Page' digunakan sebagai nilai default.
    --}}

    {{-- Style --}}
    {{-- Memanggil file CSS utama dari template Mazer --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app.css') }}">
    {{-- CSS untuk mode gelap --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/app-dark.css') }}">
    {{-- CSS khusus halaman authentication (login/register) --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/compiled/css/auth.css') }}">

    {{-- Icon --}}
    {{-- Stylesheet untuk FontAwesome (ikon-ikon UI) --}}
    <link rel="stylesheet" href="{{ asset('mazer/assets/extensions/@fortawesome/fontawesome-free/css/all.min.css') }}">

    {{-- Wajib: menyertakan style untuk Livewire --}}
    @livewireStyles
</head>

<body>

    <div id="auth">
        {{-- $slot adalah tempat dimana halaman login/register akan ditampilkan.
             Semua konten dari komponen Livewire auth akan masuk ke sini. --}}
        {{ $slot }}
    </div>

    {{-- Icon --}}
    {{-- File JS untuk icon FontAwesome --}}
    <script src="{{ asset('mazer/assets/extensions/@fortawesome/fontawesome-free/js/all.min.js') }}"></script>

    {{-- Inisialisasi tema (light/dark) bawaan Mazer --}}
    <script src="{{ asset('mazer/assets/static/js/initTheme.js') }}"></script>

    {{-- File SweetAlert2 untuk alert sukses/error --}}
    <script src="{{ asset('mazer/assets/extensions/sweetalert2/sweetalert2.all.min.js') }}"></script>

    {{-- Wajib: script Livewire agar komponen dinamis bisa berjalan --}}
    @livewireScripts

</body>

{{-- SweetAlert2 untuk notifikasi sukses --}}
{{-- Mengecek apakah ada session bernama "success-message".
     Jika ada, tampilkan popup alert sukses. --}}
@if (session('success-message'))
    <script>
        Swal.fire({
            position: "top",                 // posisi alert di bagian atas layar
            title: "{{ session('success-message') }}", // pesan dari session
            icon: "success",                // tipe alert
            showConfirmButton: false,       // tombol OK disembunyikan
            toast: true,                    // tampil seperti toast notifikasi
            timer: 2500,                    // otomatis hilang setelah 2.5 detik
        });
    </script>
@endif

</html>
