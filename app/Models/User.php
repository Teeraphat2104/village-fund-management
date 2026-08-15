<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'id_card',
        'address',
        'role',
        'status',
        'profile_photo',
        'password',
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

    public function savings(): HasMany
    {
        return $this->hasMany(MemberSaving::class);
    }

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function recordedTransactions(): HasMany
    {
        return $this->hasMany(FundTransaction::class, 'recorded_by');
    }

    public function approvedSavings(): HasMany
    {
        return $this->hasMany(MemberSaving::class, 'approved_by');
    }

    public function approvedLoans(): HasMany
    {
        return $this->hasMany(Loan::class, 'approved_by');
    }

    public function verifiedPayments(): HasMany
    {
        return $this->hasMany(LoanPayment::class, 'verified_by');
    }

    public function postedAnnouncements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'posted_by');
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMember(): bool
    {
        return $this->role === 'member';
    }

    public function isApproved(): bool
    {
        return $this->status === 'active';
    }

    public function getTotalSavingsAttribute(): float
    {
        return (float) $this->savings()
            ->where('status', 'approved')
            ->sum('amount');
    }

    public function getOutstandingDebtAttribute(): float
    {
        return (float) $this->loans()
            ->where('status', 'disbursed')
            ->sum('amount');
    }
}
