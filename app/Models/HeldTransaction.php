<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HeldTransaction extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    // PASTIKAN ANDA MENGISI BAGIAN INI
    protected $fillable = [
        'user_id',
        'reference_note',
        'cart_data',
        'discount',
    ];
}