<?php

namespace App\Livewire\Customer;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class Register extends Component
{
    // Properti yang akan menampung input dari form
    public $name;
    public $email;
    public $password;
    public $password_confirmation;

    // Aturan validasi data
    protected $rules = [
        'name' => 'required|string|max:255',                   // nama wajib diisi
        'email' => 'required|string|email|max:255|unique:users', // email wajib, format benar, dan belum pernah dipakai
        'password' => 'required|string|min:8|confirmed',       // password minimal 8 karakter & harus sama dengan konfirmasi
    ];

    public function register()
    {
        // Jalankan validasi berdasarkan aturan di atas
        $this->validate();

        // Buat user baru di database
        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password), // Enkripsi password
            'role' => 'customer',                       // Set role default = customer
        ]);

        // Login otomatis setelah berhasil daftar
        Auth::login($user);

        // Kirim pesan sukses ke user
        session()->flash('message', 'Registrasi berhasil! Selamat datang.');

        // Arahkan ke halaman dashboard customer
        return redirect()->route('customer.dashboard');
    }

    public function render()
    {
        // Tampilkan halaman register (file Blade)
        return view('livewire.customer.register');
    }
}
