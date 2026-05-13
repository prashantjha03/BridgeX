<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class Startup extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'startups';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'name',
        'founder_name',
        'email',
        'industry',
        'funding_stage',
        'description',
        'portfolio',
        'project_submissions',
        'search_keywords',
        'status',
        'approved_at',
        'rejected_at',
        'reviewed_by',
        'rejection_remark',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected function casts(): array
    {
        return [
            'portfolio' => 'array',
            'project_submissions' => 'array',
            'search_keywords' => 'array',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }
}
