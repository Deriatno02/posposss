<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
		'nama',
		'id_kategori',
		'foto',
		'barcode',
		'stok',
		'harga_beli',
		'harga_jual',
	];

	public function kategori() {
		return $this->belongsTo(Category::class, 'id_kategori');
	}
}
