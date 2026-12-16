<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('campaigns', function (Blueprint $table) {

            // Allow users to choose whether donations are accepted.
            $table->boolean('allows_donations')->default(true);

            // Allow users to choose whether physical participation is possible.
            $table->boolean('allows_participation')->default(false);

            // A donation goal is optional for physical-only actions.
            $table->decimal('goal_amount', 10, 2)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Replace NULL donation goals before making the column required again.
        DB::table('campaigns')
            ->whereNull('goal_amount')
            ->update(['goal_amount' => 0]);

        Schema::table('campaigns', function (Blueprint $table) {

            $table->dropColumn([
                'allows_donations',
                'allows_participation',
            ]);

            $table->decimal('goal_amount', 10, 2)->nullable(false)->change();
        });
    }
};
