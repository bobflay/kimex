<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bot extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'phone_number', 'phone_number_id', 'access_token', 'status',
        'category_id', 'main_language', 'main_location', 'opening_hours',
        'unavailable_message', 'prompt', 'model', 'temperature', 'limit',
        'assistant_id', 'vector_store_id', 'thread_id'
    ];

    public function flows()
    {
        return $this->hasMany(Flow::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class);
    }

    public function knowledges()
    {
        return $this->hasMany(Knowledge::class);
    }


    public function chats()
    {
        return $this->hasMany(Chat::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function menus()
    {
        return $this->hasMany(Menu::class);
    }

    public function clients()
    {
        return $this->hasManyThrough(Client::class, Chat::class, 'bot_id', 'id', 'id', 'client_id')
                    ->distinct();
    }

    public function restaurants()
    {
        return $this->hasMany(Restaurant::class);
    }   
}
