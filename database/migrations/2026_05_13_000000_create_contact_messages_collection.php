<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::create('contact_messages', function (Blueprint $collection): void {
            $collection->index('email', options: ['name' => 'contact_messages_email_idx']);
            $collection->index('company_type', options: ['name' => 'contact_messages_company_type_idx']);
            $collection->index('status', options: ['name' => 'contact_messages_status_idx']);
            $collection->index('created_at', options: ['name' => 'contact_messages_created_at_idx']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
    }
};
