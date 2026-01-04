<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Menentukan kolom mana saja yang boleh diisi (Security)
    protected $fillable = [
        'nama_pakan',
        'kategori',
        'harga_beli',
        'harga_jual'
    ];
}