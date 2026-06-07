<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['en_name', 'fa_name', 'rank', 'group', 'flag_filename'])]

class Team extends Model
{
    public function games()
    {
        return $this->hasMany(Game::class, 'team1_id')
            ->union($this->hasMany(Game::class, 'team2_id'));
    }
}
