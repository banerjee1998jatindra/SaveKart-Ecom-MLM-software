<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class UserMembership extends Model
{
    public function membership()
    {
        return $this->belongsTo(Membership::class);
    }

    public function User()
    {
        return $this->belongsTo(User::class);
    }

    public function Transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }

    public function Address()
    {
        return $this->belongsTo(AddressBook::class, 'address_id');
    }

    public function PayoutTransaction()
    {
        return $this->hasMany(PayoutTransaction::class, 'user_membership_id');
    }

    public function TodayPayoutTransaction()
    {
        return $this->hasMany(PayoutTransaction::class, 'user_membership_id')
                ->whereDate('created_at', Carbon::now('Asia/Kolkata')->toDateString());
    }
}
