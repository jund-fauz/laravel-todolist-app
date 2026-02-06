<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserPosition extends Model
{
    protected $fillable = ['user_id', 'position_id'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uuid', 'user_id');
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class, 'uuid', 'position_id');
    }
}
