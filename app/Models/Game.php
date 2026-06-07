<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['game_timestamp', 'team1_id', 'team2_id', 'team1_score', 'team2_score', 'base_points', 'is_done'])]

class Game extends Model
{
    public function team1()
    {
        return $this->belongsTo(Team::class, 'team1_id');
    }

    public function team2()
    {
        return $this->belongsTo(Team::class, 'team2_id');
    }

    public function predictions()
    {
        return $this->hasMany(Prediction::class);
    }
}
