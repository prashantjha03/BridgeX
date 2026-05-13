<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;
use MongoDB\Laravel\Schema\Blueprint;

return new class extends Migration
{
    protected $connection = 'mongodb';

    public function up(): void
    {
        Schema::create('users', function (Blueprint $collection): void {
            $collection->unique('email', options: ['name' => 'users_email_unique']);
            $collection->index('role', options: ['name' => 'users_role_idx']);
            $collection->index('status', options: ['name' => 'users_status_idx']);
        });

        Schema::create('startups', function (Blueprint $collection): void {
            $collection->index('user_id', options: ['name' => 'startups_user_id_idx']);
            $collection->unique('email', options: ['name' => 'startups_email_unique']);
            $collection->index('industry', options: ['name' => 'startups_industry_idx']);
            $collection->index('funding_stage', options: ['name' => 'startups_funding_stage_idx']);
            $collection->index('status', options: ['name' => 'startups_status_idx']);
            $collection->index('search_keywords', options: ['name' => 'startups_search_keywords_idx']);
        });

        Schema::create('corporates', function (Blueprint $collection): void {
            $collection->index('user_id', options: ['name' => 'corporates_user_id_idx']);
            $collection->unique('email', options: ['name' => 'corporates_email_unique']);
            $collection->index('industry', options: ['name' => 'corporates_industry_idx']);
            $collection->index('search_keywords', options: ['name' => 'corporates_search_keywords_idx']);
        });

        Schema::create('collaborations', function (Blueprint $collection): void {
            $collection->index('startup_id', options: ['name' => 'collaborations_startup_id_idx']);
            $collection->index('corporate_id', options: ['name' => 'collaborations_corporate_id_idx']);
            $collection->index('status', options: ['name' => 'collaborations_status_idx']);
        });

        Schema::create('requests', function (Blueprint $collection): void {
            $collection->index('startup_id', options: ['name' => 'requests_startup_id_idx']);
            $collection->index('corporate_id', options: ['name' => 'requests_corporate_id_idx']);
            $collection->index('requested_by', options: ['name' => 'requests_requested_by_idx']);
            $collection->index('status', options: ['name' => 'requests_status_idx']);
            $collection->index(
                ['startup_id' => 1, 'corporate_id' => 1, 'status' => 1],
                name: 'requests_startup_corporate_status_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('requests');
        Schema::dropIfExists('collaborations');
        Schema::dropIfExists('corporates');
        Schema::dropIfExists('startups');
        Schema::dropIfExists('users');
    }
};
