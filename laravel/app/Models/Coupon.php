<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coupon extends Model
{
    protected $fillable = [
        'code',
        'discount_type',
        'value',
        'apply_to_type',
        'apply_to_id',
        'is_active',
    ];
}
