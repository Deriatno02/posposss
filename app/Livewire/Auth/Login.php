<?php

namespace App\Livewire\Auth;

//Pastikan menulisnya karena use ini penting
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\{On, Url, Layout, Title, Locked, Validate};

class Login extends Component
{
    #[Title('Login')] // Judul halaman
    #[Layout('components.layouts.auth')] // Layout yang digunakan

    // Property
    public $email, $password; // Properti untuk menyimpan input pengguna

    // Validation
    protected $rules = [
        'email'    => 'required|email',
        'password' => 'required|min:4'
    ];

    // Pesan validasi custom
    protected $messages = [
        'email.required'    => 'Email wajib diisi',
        'email.email'       => 'Format email tidak valid',
        'password.required' => 'Password wajib diisi',
        'password.min'      => 'Password minimal 4 karakter'
    ];

    // realtime validation
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function login()
    {
        $this->validate();

        if (Auth::attempt(['email' => $this->email, 'password' => $this->password])) { // Cek apakah data pengguna valid
            session()->flash('success-message', 'Berhasil Login!'); // Pesan sukses setelah login
            // Cek jika ada query string redirect
            if (request('redirect')) {
                return redirect()->route(request('redirect'));
            }
            // Redirect sesuai role user
            if (Auth::user()->role == 'admin') {
                return redirect()->route('produk.index'); // Arahkan ke produk jika admin
            } elseif (Auth::user()->role == 'kasir') {
                return redirect()->route('transaksi'); // Arahkan ke transaksi jika kasir
            } elseif (Auth::user()->role == 'customer') {
                return redirect()->route('customer.dashboard'); // Arahkan ke dashboard customer
            }
        } else {
            session()->flash('error-message', 'Login gagal, periksa email atau password anda');
        }
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
