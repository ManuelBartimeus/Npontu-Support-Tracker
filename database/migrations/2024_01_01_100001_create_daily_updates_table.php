<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Stores each personnel's daily status update for an activity.
     */
    public function up(): void
    {
        Schema::create('daily_updates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('activity_id')->constrained('activities')->cascadeOnDelete();
            $table->foreignId('updated_by')->constrained('users')->cascadeOnDelete();
            $table->enum('status', ['done', 'pending'])->default('pending');
            $table->text('remark');
            $table->date('update_date');
            $table->timestamp('created_at')->useCurrent();

            // Prevent duplicate updates: same activity, same user, same day
            $table->unique(['activity_id', 'updated_by', 'update_date'], 'unique_daily_update');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_updates');
    }
};
