<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Events extends Model
{
    protected $table = "events";
    protected $fillable = [
        "event_name",
        "event_location",
        "event_date",
        "total_ticket"
    ];

    public function transactions(){
        return $this->hasMany(Transactions::class, 'event_id');
    }

    public function getRemainingTicket(){
        $sold = $this->transactions()->sum('ticket_quantity');
        return $this->ticket_total - $sold;
    }
}
