<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Note: MongoDB is schema-less, but we document the fields here for reference
        // The fields will be added when models are saved with the new attributes
        
        // For Corporates collection:
        // - status: string (pending, approved, rejected)
        // - approved_at: datetime
        // - rejected_at: datetime
        // - reviewed_by: string (user_id)
        // - rejection_remark: string
        
        // For Startups collection:
        // - rejection_remark: string (already has other approval fields)
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // MongoDB is schema-less, fields can remain in documents
        // or be manually removed if needed
    }
};
