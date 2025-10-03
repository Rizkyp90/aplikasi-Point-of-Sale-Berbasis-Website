<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CashierSession extends Model
{
    protected $fillable = [
    'user_id', 'start_amount', 'end_amount', 'calculated_end_amount',
    'status', 'notes', 'closed_at'
    ];
    // Relasi ke User (Kasir)
    public function user() {
        return $this->belongsTo(User::class);
    }
    // Relasi ke Transactions
    public function transactions() {
        return $this->hasMany(Transaction::class);
    }
}
