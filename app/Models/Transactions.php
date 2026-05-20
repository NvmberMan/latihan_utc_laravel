<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transactions extends Model
{
    protected $table = "transactions";
    protected $fillable = [
        "event_id",
        "payment_method_id",
        "customer_name",
        "ticket_quantity",
    ];

    public function payment_method(){
        return $this->belongsTo(PaymentMethods::class, 'payment_method_id');
    }

    public function event(){
        return $this->belongsTo(Events::class, 'event_id');
    }

    
}
