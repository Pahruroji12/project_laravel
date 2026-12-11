<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class transaction_detail extends Model
{
    //
    protected $fillable = [
        'transaction_id',
        'product_id',
        'quantity',
        'harga_satuan',
        'total_harga',
    ];
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}
