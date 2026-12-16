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
        // Each row represents one submitted version of a campaign.
        Schema::create('campaign_versions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('campaign_id')
                ->constrained()
                ->restrictOnDelete();

            $table->unsignedInteger('version_number');

            $table->string('title');
            $table->text('description')->nullable();
            $table->decimal('goal_amount', 10, 2)->nullable();

            $table->boolean('allows_donations')->default(true);
            $table->boolean('allows_participation')->default(false);

            $table->string('status')->default('pending_review');

            $table->foreignId('approved_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('approved_at')->nullable();

            $table->foreignId('rejected_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamp('rejected_at')->nullable();

            $table->timestamps();

            $table->unique(['campaign_id', 'version_number']);
            $table->index(['status', 'created_at']);
        });

        // The campaign points to the version currently visible to the public.
        Schema::table('campaigns', function (Blueprint $table) {
            $table->foreignId('current_version_id')
                ->nullable()
                ->constrained('campaign_versions')
                ->nullOnDelete();
        });

        // Media belongs to a specific version, while campaign_id keeps it
        // connected to the main campaign record for existing relationships.
        Schema::table('campaign_media', function (Blueprint $table) {
            $table->foreignId('campaign_version_id')
                ->nullable()
                ->constrained('campaign_versions')
                ->nullOnDelete();
        });

        // Preserve existing campaigns by creating version 1 for each one.
        // Approved campaigns become the currently published version.
        $campaigns = DB::table('campaigns')->orderBy('id')->get();

        foreach ($campaigns as $campaign) {
            $versionId = DB::table('campaign_versions')->insertGetId([
                'campaign_id' => $campaign->id,
                'version_number' => 1,
                'title' => $campaign->title,
                'description' => $campaign->description,
                'goal_amount' => $campaign->goal_amount,
                'allows_donations' => $campaign->allows_donations,
                'allows_participation' => $campaign->allows_participation,
                'status' => $campaign->status,
                'approved_by_user_id' => $campaign->approved_by_user_id,
                'approved_at' => $campaign->approved_at,
                'created_at' => $campaign->created_at,
                'updated_at' => $campaign->updated_at,
            ]);

            if ($campaign->status === 'approved') {
                DB::table('campaigns')
                    ->where('id', $campaign->id)
                    ->update(['current_version_id' => $versionId]);
            }

            // Attach existing media to the version created above.
            DB::table('campaign_media')
                ->where('campaign_id', $campaign->id)
                ->whereNull('campaign_version_id')
                ->update(['campaign_version_id' => $versionId]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('campaign_media', function (Blueprint $table) {
            $table->dropForeign(['campaign_version_id']);
            $table->dropColumn('campaign_version_id');
        });

        Schema::table('campaigns', function (Blueprint $table) {
            $table->dropForeign(['current_version_id']);
            $table->dropColumn('current_version_id');
        });

        Schema::dropIfExists('campaign_versions');
    }
};
