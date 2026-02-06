<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Position extends Model
{
    protected $fillable = ['name'];

    public function userPosition(): HasOne
    {
        return $this->hasOne(UserPosition::class, 'position_id', 'uuid');
    }
}
