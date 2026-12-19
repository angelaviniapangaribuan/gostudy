<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingMenuItem extends Model
{
    protected $fillable = ['booking_id', 'menu_item_id', 'menu_item_name', 'quantity', 'unit_price', 'subtotal'];

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }
}
