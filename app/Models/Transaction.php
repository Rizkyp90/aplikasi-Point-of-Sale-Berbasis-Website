<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'cashier_session_id', 
        'total_amount',
        'discount',
        'payment_method',
        'cash_received',
    ];

    // Relasi: Satu Transaksi milik satu User (Kasir)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Satu Transaksi punya banyak Detail Transaksi
    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function cashierSession() {
    return $this->belongsTo(CashierSession::class);
}
}