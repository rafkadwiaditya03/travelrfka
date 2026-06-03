<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'type', 'amount', 'description'])]
class WalletTransaction extends Model
{
    use HasFactory;

    /**
     * Mendapatkan user pemilik transaksi ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
