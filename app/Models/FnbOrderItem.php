<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FnbOrderItem extends Model
{
    protected $fillable = ['fnb_order_id', 'menu_item_id', 'menu_item_name', 'quantity', 'unit_price', 'subtotal'];

    public function order(): BelongsTo
    {
        return $this->belongsTo(FnbOrder::class, 'fnb_order_id');
    }
}
