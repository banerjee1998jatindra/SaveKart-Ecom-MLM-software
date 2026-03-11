<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements HasMedia
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, HasRoles, InteractsWithMedia;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'first_name',
        'last_name',
        'email',
        'phone',
        'password', 
        'membership_status',
        'sponsor_id',
        'parent_id',
        'decode_password',
        'direct_bonus_wallet',
        'wallet',
        'date_of_birth'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function business()
    {
        return $this->hasOne(UserBusiness::class, 'user_id', 'id');
    }

    public function audit()
    {
        return $this->hasMany(Audit::class);
    }

    public function specialization()
    {
        return $this->belongsToMany(
            CertificationType::class,
            'auditorspecializations',
            'auditor_id',
            'certificate_id'
        );
    }

    public function children()
    {
        return $this->hasMany(User::class, 'parent_id');
    }

    public function parent()
    {
        return $this->belongsTo(User::class, 'parent_id');
    }

    public function getUserTree()
    {
        $data = [
            'id' => $this->id,
            'name' => $this->name,
            'member_number' => $this->sponsor_id,
            'status' => $this->status ?? 'active',
            'profile_image' => '',
            'children' => []
        ];

        foreach ($this->children as $child) {
            $data['children'][] = $child->getUserTree();
        }

        return $data;
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'user_id');
    }

    public function user_membership()
    {
        return $this->hasMany(UserMembership::class, 'user_id');
    }

    public function payout_transactions()
    {
        return $this->hasMany(PayoutTransaction::class, 'user_id');
    }

    public function address_book()
    {
        return $this->hasMany(AddressBook::class, 'user_id');
    }

    public function IncomeClaimTransaction()
    {
        return $this->hasMany(IncomeClaimTransaction::class, 'user_id');
    }
}
