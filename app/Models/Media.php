<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Media extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'type',       // The media type (photo, video, audio, pdf)
        'url',        // The file path or URL of the media
        'metadata',   // Additional data like resolution or duration
    ];

    /**
     * The attributes that should be cast to native types.
     *
     * @var array
     */
    protected $casts = [
        'metadata' => 'json',  // Automatically casts the metadata to an array
    ];

    /**
     * Get the parent mediable model (Catalogue, CatalogueItem, etc.).
     */
    public function mediable()
    {
        return $this->morphTo();
    }
}
