<?php

// app/Models/LoanApplication.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class LoanApplication extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'user_id', 'amount', 'tenor_months', 'status', 
        'scoring_data', 'rejection_reason', 'contract_details', 'disbursal_method'
    ];
    
    protected $casts = [
        'scoring_data' => 'array',
        'contract_details' => 'array',
    ];

    /**
     * Get the user that owns the loan application.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getIsOverdueAttribute()
    {
        return $this->status !== 'paid' && Carbon::now()->gt(Carbon::parse($this->due_date));
        if (!$this->due_date) return false;
        return $this->status === 'active' && Carbon::now()->gt(Carbon::parse($this->due_date));
    }

    public function getOverdueDaysAttribute()
    {
        if ($this->is_overdue) {
            return Carbon::parse($this->due_date)->diffInDays(Carbon::now());
        }
        return 0;
    }
    /**
     * Get the payments (installments) for the loan application.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }
}