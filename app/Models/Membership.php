<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Membership extends Model implements HasMedia
{
    use InteractsWithMedia;
    protected $fillable = [
        'plan_id',
        'plan_name',
        'invest_amount',
        'return_percentage',
        'return_amonut',
        'direct_register',
        'description',
        'created_by_id',
        'is_visible',
    ];

    public function membershipProducts()
    {
        return $this->hasMany(MembershipProduct::class);
    }

    public function products()
    {
        return $this->belongsToMany(Product::class, 'membership_products', 'membership_id', 'product_id');
    }

    public function getDescriptionsAttribute()
    {
        return json_decode($this->description, true) ?? [];
    }


    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }

    public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }


}
