<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $table = 'bookings';
    protected $fillable = ['user_id', 'customer_id', 'room_id', 'room_type', 'booking_number', 'check_in_date', 'check_out_date', 'guests', 'total_price', 'status'];
}