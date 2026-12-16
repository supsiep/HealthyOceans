<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        foreach (['campaigns', 'campaign_versions'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                // Only used by actions that people can join in person.
                $table->string('location')->nullable()->after('starts_at');
                $table->time('start_time')->nullable()->after('location');
            });
        }
    }

    public function down(): void
    {
        foreach (['campaign_versions', 'campaigns'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn(['location', 'start_time']);
            });
        }
    }
};
