<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentMethods extends Model
{
    protected $table = "payment_methods";
    protected $fillable = [
        "name"
    ];

    // public function transactions(){
    //     return $this->hasMany(Transactions::class, 'payment_method_id');
    // }
}
