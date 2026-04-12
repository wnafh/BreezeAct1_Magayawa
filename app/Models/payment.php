<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class payment extends Model
{
     protected $table = 'payments';
    protected $fillable = ['booking_id', 'payment_number', 'payment_type', 'amount', 'status', 'transaction_id'];
}
