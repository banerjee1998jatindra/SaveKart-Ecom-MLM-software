<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomeClaimTransaction extends Model
{
     public function updatedBy()
    {
        return $this->belongsTo(User::class, 'updated_by_id');
    }

    public function User()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
