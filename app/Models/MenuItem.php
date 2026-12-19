<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    protected $fillable = ['name', 'category', 'description', 'price', 'image_url', 'is_available'];

    protected function casts(): array
    {
        return ['price' => 'integer', 'is_available' => 'boolean'];
    }
}
