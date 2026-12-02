<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Nullable so this migration also works when users already exist.
            // The User model assigns the default "user" role to new accounts.
            $table->foreignId('role_id')
                ->nullable()
                ->constrained('roles')
                ->restrictOnDelete();

            $table->string('city')->nullable();
            $table->timestamp('profile_completed_at')->nullable();
            $table->softDeletes();

            // Users may register with their email/password first and complete
            // their profile (name and city) later.
            $table->string('name')->nullable()->change();
        });

        // Existing accounts are assigned the default role after RoleSeeder runs.
        // Keep role_id nullable during migration to avoid breaking existing data.
    }

    public function down(): void
    {
        // A rollback to the original Breeze schema requires name to be non-null.
        DB::table('users')->whereNull('name')->update(['name' => 'Onbekend']);

        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn([
                'role_id',
                'city',
                'profile_completed_at',
                'deleted_at',
            ]);

            $table->string('name')->nullable(false)->change();
        });
    }
};
