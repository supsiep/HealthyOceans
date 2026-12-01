<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_badges', function (Blueprint $table) {
            $table->foreignId('user_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->foreignId('badge_id')
                ->constrained('badges')
                ->cascadeOnDelete();
            $table->foreignId('awarded_by_user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->timestamp('awarded_at')->useCurrent();

            $table->primary(['user_id', 'badge_id']);
            $table->index('awarded_by_user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_badges');
    }
};
