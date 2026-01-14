<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MeetAndGreet extends Model
{
    protected $table = 'trv_mng_product'; // custom table
    protected $guarded = [];
    public function airport()
    {
        return $this->belongsTo(Airport::class, 'airportId ', 'id',);
    }
}
