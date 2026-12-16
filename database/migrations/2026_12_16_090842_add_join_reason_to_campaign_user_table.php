<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('campaign_user', function (Blueprint $table) {
            // One of the App\Enums\JoinReason values. Null for people who joined earlier.
            $table->string('join_reason')->nullable()->after('user_id');
        });
    }

    public function down(): void
    {
        Schema::table('campaign_user', function (Blueprint $table) {
            $table->dropColumn('join_reason');
        });
    }
};
