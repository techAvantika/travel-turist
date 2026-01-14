<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airport extends Model
{
    protected $table = 'trv_airport';

    protected $fillable = ['Name'];
    public function products()
    {
        return $this->hasMany(MeetAndGreet::class, 'airportId', 'id');
    }
}
