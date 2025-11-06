<?php

namespace App\Models\Order;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $table = 'orders';
    protected $primaryKey = 'order_no';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'orderer_full_name',
        'orderer_email',
        'orderer_phone',
        'order_type',
        'subtotal_price',
        'tax_price',
        'tip_price',
        'grand_total_price',
        'order_status',
        'payment_status',
        'fulfillment_date',
        'is_del'
    ];
}
