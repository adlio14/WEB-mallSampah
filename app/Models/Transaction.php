<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'phone',
        'address',
        'product_id',
        'user_voucher_id',
        'original_price',
        'discount_amount',
        'final_price',
        'status',
        'snap_token',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function userVoucher()
    {
        return $this->belongsTo(UserVoucher::class);
    }
}
