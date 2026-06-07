<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'en_name', 'fa_name', 'points', 'rank', 'prev_rank', 'image_filename'])]

class UserProfile extends Model
{
    public function user()
    {
        $this->belongsTo(User::class);
    }
}
