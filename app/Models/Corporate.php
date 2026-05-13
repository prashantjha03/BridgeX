<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;
use MongoDB\Laravel\Eloquent\Model;

class Corporate extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'corporates';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'company_name',
        'representative_name',
        'email',
        'industry',
        'collaboration_interest',
        'requirements',
        'saved_startup_ids',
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
            'requirements' => 'array',
            'saved_startup_ids' => 'array',
            'search_keywords' => 'array',
            'approved_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }
}
