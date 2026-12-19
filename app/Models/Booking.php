<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_code', 'user_id', 'branch_id', 'room_id', 'booking_date', 'start_time', 'end_time',
        'duration_hours', 'subtotal', 'student_pass_used', 'discount_amount', 'fnb_subtotal', 'total_amount',
        'payment_method', 'payment_status', 'status',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'student_pass_used' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function branch(): BelongsTo
    {
        return $this->belongsTo(Branch::class);
    }

    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    public function fnbItems(): HasMany
    {
        return $this->hasMany(BookingMenuItem::class);
    }
}
