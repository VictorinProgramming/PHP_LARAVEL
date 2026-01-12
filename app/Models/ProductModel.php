<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductModel extends Model
{
    protected $table = 'products';

    protected $fillable = [
        'base_price',
        'weight',
        'state',
        'customer_type',
        'quantity'
    ];
}
