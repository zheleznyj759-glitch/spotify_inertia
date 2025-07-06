<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Category;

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

    public function artist()
    {
        return $this->belongsTo(User::class, 'artist_id');
    }

    public function distributor()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function genre()
    {
        return $this->belongsTo(Category::class, 'genre_id');
    }
}
