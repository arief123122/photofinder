<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Event;

class Photo extends Model
{
    protected $fillable = [
        'event_id',
        'photo_path',
        'bib_number',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}