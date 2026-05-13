<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class CollaborationRequest extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'requests';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'startup_id',
        'corporate_id',
        'requested_by',
        'message',
        'objective',
        'timeline',
        'status',
        'responded_at',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'responded_at' => 'datetime',
        ];
    }
}
