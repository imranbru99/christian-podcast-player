<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CastEpisode extends Model
{
    protected $table = 'cast_episodes';

    protected $fillable = ['episode_title', 'speaker_name', 'heard_on', 'scripture', 'paused_at', 'finished', 'takeaway'];

    protected $casts = ['heard_on' => 'date', 'finished' => 'boolean'];
}
