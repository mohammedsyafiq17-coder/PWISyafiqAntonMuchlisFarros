<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PlayerScore extends Model
{
    use HasFactory;

    protected $fillable = [
        'player_name',
        'chapter_id',
        'score',
        'stars',
        'muscles_learned',
    ];
}