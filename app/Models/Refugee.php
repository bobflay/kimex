<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Refugee extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'full_name',
        'date_of_birth',
        'gender',
        'nationality',
        'location',
        'contact_number',
        'emergency_contact',
        'health_info',
        'dependents_count',
        'dependents_details',
        'aid_required',
        'photo_path',
        'unique_id',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
    ];
}