<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Recharge extends Model
{
    protected $fillable = [
        'user_id',
        'type',
        'orderid',
        'txid',
        'opid',
        'number',
        'amount',
        'status',
        'operator_code',
        'circle_code',
        'api_response'
    ];

    public function operator()
    {
        return $this->belongsTo(OperatorCode::class, 'operator_code', 'operator_code');
    }

    public function circle()
    {
        return $this->belongsTo(CircleCode::class, 'circle_code', 'circle_code');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id','id');
    }
}
