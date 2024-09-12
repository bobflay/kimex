<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Flow extends Model
{
    use HasFactory;

    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    public function states()
    {
        return $this->hasMany(State::class);
    }
}
