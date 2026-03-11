<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MembershipProduct extends Model
{
   protected $fillable = [
        'membership_id',
        'product_id',
        'is_active'
    ];

    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }


}
