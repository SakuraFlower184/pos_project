<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayHistory extends Model
{
    //
     protected $fillable=[
        'user_name',
        'phone',
        'address',
        'payslip_image',
        'payment_method',
        'order_code',
        'total_amt',
    ];
}
