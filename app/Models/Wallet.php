<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wallet extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'balance',
        'pending_balance',
        'total_withdrawn',
    ];

    protected $casts = [
        'balance' => 'decimal:2',
        'pending_balance' => 'decimal:2',
        'total_withdrawn' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function transactions()
    {
        return $this->hasMany(WalletTransaction::class, 'wallet_id')->latest('id');
    }

    public function credit(float $amount, string $description, ?string $referenceId = null): void
    {
        $this->increment('balance', $amount);
        
        $this->transactions()->create([
            'amount' => $amount,
            'type' => 'credit',
            'description' => $description,
            'reference_id' => $referenceId,
            'created_at' => now(),
        ]);
    }

    public function debit(float $amount, string $description, ?string $referenceId = null): bool
    {
        if ($this->balance < $amount) {
            return false;
        }

        $this->decrement('balance', $amount);
        
        $this->transactions()->create([
            'amount' => $amount,
            'type' => 'debit',
            'description' => $description,
            'reference_id' => $referenceId,
            'created_at' => now(),
        ]);

        return true;
    }
}
