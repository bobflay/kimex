<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    use HasFactory;

    protected $table = 'clients';

    protected $fillable = ['name', 'phone'];

    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    public function bots()
    {
        return $this->hasManyThrough(Bot::class, Chat::class);
    }
}
