<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    $fillable = [
        'username',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }   
}
