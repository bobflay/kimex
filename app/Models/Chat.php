<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    protected $fillable = ['client_id', 'question', 'answer', 'bot_id', 'type', 'image_url', 'audio_url'];

    public function bot()
    {
        return $this->belongsTo(Bot::class);
    }

    // public function getImageUrlAttribute($image_url)
    // {
    //     return str_replace($image_url,'home/forge/xflight/storage/app/public/','');
    // }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
