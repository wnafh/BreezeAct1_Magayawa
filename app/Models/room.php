<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class room extends Model
{
    protected $table = 'rooms';
    protected $fillable = ['room_number', 'type', 'price_per_night', 'max_guests', 'status', 'description'];
}
