<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'destination', 'image_url', 'price', 'travelers', 'total', 'date', 'status', 'type'])]
class Booking extends Model
{
    use HasFactory;

    /**
     * Mendapatkan user pemilik pemesanan ini.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
