<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    const UPDATED_AT = null; 

    protected $fillable = [
        'product_id', 
        'type', 
        'qty', 
        'keterangan',
        'reference_type',
        'reference_id',
        'created_by'
    ];

    // INI YANG KURANG: Relasi ke model Product
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}