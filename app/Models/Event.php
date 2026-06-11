<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Photo;

class Event extends Model
{
    protected $fillable = [
        'name',
        'location',
        'event_date',
        'description',
        'cover_image',
    ];

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }
}