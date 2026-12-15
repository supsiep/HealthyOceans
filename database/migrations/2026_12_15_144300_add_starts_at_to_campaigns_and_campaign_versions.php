<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {
            // The day the activity described in the campaign takes place.
            $table->date('starts_at')->nullable()->after('allows_participation');
        });

        Schema::table('campaign_versions', function (Blueprint $table) {
            $table->date('starts_at')->nullable()->after('allows_participation');
        });

        // Existing campaigns are treated as started on the day they were created.
        DB::table('campaigns')->update(['starts_at' => DB::raw('DATE(created_at)')]);
        DB::table('campaign_versions')->update(['starts_at' => DB::raw('DATE(created_at)')]);
    }

    public function down(): void
    {
        Schema::table('campaign_versions', function (Blueprint $table) {
            $table->dropColumn('starts_at');
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropColumn('starts_at');
        });
    }
};
