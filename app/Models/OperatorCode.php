<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OperatorCode extends Model
{
    protected $fillable = [
        'operator_name',
        'operator_code',
        'service'
    ];
}
