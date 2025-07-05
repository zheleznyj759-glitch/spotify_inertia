<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Track extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'cover_path',
        'audio_path',
        'file_name',
        'file_type',
        'codec_name',
        'bit_rate',
        'sample_rate',
        'duration',
        'created_by',
        'artist_id',
        'genre_id',
    ];
}
