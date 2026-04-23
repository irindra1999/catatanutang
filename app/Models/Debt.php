<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'amount',
        'type',
        'description',
        'date',
        'status',
        'remaining_amount',
        'tenor',
        'remaining_tenor',
        'due_day',
        'monthly_installment',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'remaining_amount' => 'decimal:2',
        'monthly_installment' => 'decimal:2',
    ];

    public function isPaidThisMonth()
    {
        return $this->payments()
            ->whereMonth('date', now()->month)
            ->whereYear('date', now()->year)
            ->exists();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(DebtPayment::class);
    }
}
