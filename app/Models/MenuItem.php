<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MenuItem extends Model
{
    use HasFactory;

    protected $fillable = ['menu_id', 'name', 'price', 'description', 'calories'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }

    public function objectItems()
    {
        return $this->hasMany(ObjectItem::class);
    }

    public function media()
    {
        return $this->morphMany(Media::class, 'mediable');
    }
}
