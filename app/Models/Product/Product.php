<?php

namespace App\Models\Product;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';
    protected $primaryKey = 'product_no';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'product_id',
        'product_name',
        'product_description',
        'product_image_url',
        'quantity',
        'sold_quantity',
        'standard_price',
        'deluxe_price',
        'luxury_price',
        'category_no',
        'created_by',
        'updated_by',
        'is_del'
    ];
}
