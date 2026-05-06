<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Knowledge extends Model
{
    use HasFactory;

    protected $fillable = ['question', 'answer', 'bot_id'];

    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }
}
