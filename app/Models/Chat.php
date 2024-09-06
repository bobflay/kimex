<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = ['traveler_id','question','answer'];


    public function traveler()
    {
        return $this->belongsTo(Traveler::class);
    }

}
