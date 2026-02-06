<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Str;

class Task extends Model
{
    protected $fillable = ['todo', 'start_date', 'end_date',
        'user_id'
    ];

    protected $primaryKey = 'uuid';

    protected $keyType = 'string';

    public $incrementing = false;

    /**
     * Indicates if the model should be timestamped.
     *
     * @var bool
     */
    public $timestamps = true;

    protected static function booted()
    {
        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }
}
