<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NiyyahAim extends Model
{
    protected $table = 'niyyah_aims';

    protected $fillable = ['niyyah_name', 'review_on', 'proof', 'seen', 'weeks', 'sphere', 'review'];

    protected $casts = ['review_on' => 'date', 'seen' => 'boolean'];
}
