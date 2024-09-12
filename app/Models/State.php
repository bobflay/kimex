<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class State extends Model
{
    use HasFactory;

    public function flow()
    {
        return $this->belongsTo(Flow::class);
    }


    public function nextState()
    {
        return $this->belongsTo(State::class, 'next_state_id');
    }
}
