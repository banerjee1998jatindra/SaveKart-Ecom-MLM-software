<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    const GET_MEMBERSHIP = 'get_membership';
    const DIRECT_BONUS = 'direct_bonus';
    const REPURCHASE_BONUS = 'repurchase_bonus';
    const WITHDRAWAL = 'withdrawal';
    const RECHARGE = 'recharge';
    const PRODUCT_PURCHASE = 'product_purchage';
    const DIRECT_WALLET = 'direct_wallet';
    const WALLET = 'wallet';
    const DEBIT = 'debit';
    const CREDIT = 'credit';
    const PAYOUT = 'payout';

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function generated_against_user()
    {
        return $this->belongsTo(User::class, 'generated_against');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by_id');
    }
}
