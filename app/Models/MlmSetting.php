<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MlmSetting extends Model
{
    protected $fillable = [
        'name',
        'percentage',
        'status'
    ];

    const DIRECT_BONUS = 'direct_bonus';
    const REPURCHASE_BONUS = 'repurchase_bonus';
}
