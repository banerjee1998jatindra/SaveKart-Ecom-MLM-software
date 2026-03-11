<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutTransaction extends Model
{
    public function created_by()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
