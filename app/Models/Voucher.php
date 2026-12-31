<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Voucher extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'points_required',
        'discount_amount',
        'is_active',
    ];

    public function userVouchers()
    {
        return $this->hasMany(UserVoucher::class);
    }
}
