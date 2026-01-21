<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'kyc_status',      // pending, verified, rejected
        'profile_data',    // JSON semua data KYC
        'ktp_photo',       // FOTO KTP
        'phone_number',
        'pin',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'profile_data' => 'array', // Sangat dianjurkan!
    ];

    /**
     * Relasi ke LoanApplication
     */
    public function loanApplications(): HasMany
    {
        return $this->hasMany(LoanApplication::class, 'user_id');
    }
}
