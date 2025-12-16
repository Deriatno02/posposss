<?php

namespace App\Livewire\Admin\Kategori;

use App\Models\Category;
use Livewire\Attributes\{On, Layout, Title};
use Livewire\Component;

class Form extends Component
{
    #[Title('Form Kategori')]
    #[Layout('components.layouts.app')]

    // Property untuk input form dan ID kategori jika mode edit
    public $nama, $kategoriId, $kategori;

    // Aturan validasi input
    protected $rules = [
        'nama' => 'required|string|max:255',
    ];

    // Pesan error yang lebih ramah saat validasi gagal
    protected $messages = [
        'nama.required' => 'Nama kategori harus diisi.',
    ];

    // Method bantu untuk isi form jika sedang mode edit
    private function assignKategoriData($kategori)
    {
        if ($kategori) {
            $this->nama = $kategori->nama;
        }
    }

    // Saat component pertama kali dipanggil
    public function mount($kategoriId = NULL)
    {
        $this->kategoriId = $kategoriId;

        // Jika ada ID, berarti mode edit, isi field form
        if ($kategoriId) {
            $this->kategori = Category::findOrFail($kategoriId);
            $this->assignKategoriData($this->kategori);
        }
    }

    // Method untuk membuat atau mengedit kategori
    public function simpan()
    {
        $this->validate(); // Validasi data sebelum simpan

        // Simpan atau update kategori dengan kondisi ID
        Category::updateOrCreate(
            ['id' => $this->kategoriId],
            [
                'nama' => $this->nama,
            ]
        );

        // Tampilkan notifikasi sukses
        session()->flash('success', 'Kategori berhasil disimpan.');

        // Redirect ke halaman index kategori
        $this->redirectRoute('kategori.index', navigate: true);
    }

    // Validasi saat field tertentu diubah (real-time)
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    // Untuk memberi kelas border saat validasi form
    public function isValid($field)
    {
        if ($this->getErrorBag()->has($field)) {
            return 'border-danger';
        }

        return isset($this->$field) ? 'border-success' : '';
    }

    public function render()
    {
        return view('livewire.admin.kategori.form');
    }
}