<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Collaboration extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'collaborations';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'startup_id',
        'corporate_id',
        'request_id',
        'title',
        'summary',
        'status',
        'milestones',
        'started_at',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'milestones' => 'array',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }
}
