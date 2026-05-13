<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class ContactMessage extends Model
{
    protected $connection = 'mongodb';

    protected $table = 'contact_messages';

    /**
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'company_type',
        'message',
        'status',
    ];
}
