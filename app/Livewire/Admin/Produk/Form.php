<?php

namespace App\Livewire\Admin\Produk;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Attributes\{On, Layout, Title};
use Livewire\WithFileUploads;
use Livewire\Component;

class Form extends Component
{
    use WithFileUploads;

    #[Title('Form Produk')]
    #[Layout('components.layouts.app')]

    // Property untuk input form dan ID produk jika mode edit
    public $nama, $stok, $harga_beli, $harga_jual, $produkId, $produk;
    public $kategori, $id_kategori = "";
    public $foto, $existingFoto;

    // Aturan validasi input
    protected function rules()
    {
        $rules =  [
            'nama'        => 'required|string|max:255',
            'id_kategori' => 'required|exists:categories,id', // Validasi kategori
            'stok'        => 'required|integer|min:0',
            'harga_beli'  => 'required|numeric|min:0',
            'harga_jual'  => 'required|numeric|min:0',
        ];

        if ($this->produkId) {
            $rules['foto'] = 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'; // jika mode edit (ada produkId), foto boleh kosong
        } else {
            $rules['foto'] = 'required|image|mimes:jpeg,png,jpg,webp|max:2048'; // jika mode create (tidak ada produkId), foto harus diisi
        }

        return $rules;
    }

    // Pesan error yang lebih ramah saat validasi gagal
    protected $messages = [
        'nama.required'        => 'Nama produk harus diisi.',
        'stok.required'        => 'Stok produk harus diisi.',
        'harga_beli.required'  => 'Harga beli produk harus diisi.',
        'harga_jual.required'  => 'Harga jual produk harus diisi.',
        'id_kategori.required' => 'Kategori harus diisi.', // Pesan untuk kategori
        'id_kategori.exists'   => 'Kategori yang dipilih tidak valid.', // Pesan untuk kategori
        'foto.required'        => 'Gambar produk harus diunggah.',
        'foto.image'           => 'File yang diunggah harus berupa gambar.',
        'foto.mimes'           => 'Gambar harus berformat jpeg, png, jpg, atau webp.',
        'foto.max'             => 'Ukuran gambar maksimal 2MB.',
    ];

    // Method bantu untuk isi form jika sedang mode edit
    private function assignProdukData($produk)
    {
        if ($produk) {
            $this->nama         = $produk->nama;
            $this->stok         = $produk->stok;
            $this->harga_beli   = $produk->harga_beli;
            $this->harga_jual   = $produk->harga_jual;
            $this->id_kategori  = $produk->id_kategori;
            $this->existingFoto = $produk->foto;
        }
    }

    // Saat component pertama kali dipanggil
    public function mount($produkId = NULL)
    {
        $this->produkId = $produkId;
        $this->kategori = Category::get(); // Ambil semua kategori

        // Jika ada ID, berarti mode edit, isi field form
        if ($produkId) {
            $this->produk = Product::findOrFail($produkId);
            $this->assignProdukData($this->produk);
        }
    }

    // Method untuk membuat atau mengedit produk
    public function simpan()
    {
        $this->validate(); // Validasi data sebelum simpan

        if ($this->foto) {
            $fileName = $this->foto->getClientOriginalName(); // Ambil nama asli file foto
            $fotoProduk = $this->foto->storePubliclyAs('produk', $fileName, 'public'); // Simpan foto ke storage publik

            // Hapus gambar lama jika ada gambar baru yang diunggah
            if ($this->produk && $this->produk->foto && $this->foto) {
                Storage::disk('public')->delete($this->produk->foto); // Hapus gambar lama dari storage
            }
        } else {
            $fotoProduk = $this->existingFoto ?? null; // Jika tidak ada gambar baru, gunakan gambar lama
        }

        // Data Dasar
        $data = [
            'nama'        => $this->nama,
            'id_kategori' => $this->id_kategori,
            'stok'        => $this->stok,
            'foto'        => $fotoProduk,
            'harga_beli'  => $this->harga_beli,
            'harga_jual'  => $this->harga_jual,
        ];
        
        // Tambahkan barcode jika produk sedang dibuat
        if (!$this->produkId) {
            $data['barcode'] = 'PRODUK' . strtoupper(Str::random(8)); // Buat ID unik untuk produk baru
        }
        
        // Simpan atau update produk dengan kondisi ID
        Product::updateOrCreate(
            ['id' => $this->produkId],
            $data
        );

        // Tampilkan notifikasi sukses
        session()->flash('success', 'Produk berhasil disimpan.');

        // Redirect ke halaman index produk
        $this->redirectRoute('produk.index', navigate: true);
    }

    // Validasi saat field tertentu diubah (real-time)
    public function updated($propertyName)
    {
        $this->validateOnly($propertyName);
    }

    public function isValid($field)
    {
        // Jika ada error pada field, kembalikan kelas 'border-danger'
        if ($this->getErrorBag()->has($field)) {
            return 'border-danger';
        }

        // Jika field memiliki nilai valid, kembalikan kelas 'border-success'
        if (!empty($this->$field)) {
            return 'border-success';
        }

        // Jika tidak ada error dan field kosong, kembalikan string kosong (tidak ada kelas tambahan)
        return '';
    }

    public function render()
    {
        return view('livewire.admin.produk.form');
    }
}
