<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    protected $guarded = [];

    public function letters() { return $this->hasMany(BookingLetter::class); }
}
