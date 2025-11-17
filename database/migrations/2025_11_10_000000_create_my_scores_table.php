<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('my_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('user_id');
            $table
                ->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();
            $table->integer('score')->default(0);
            $table->unsignedInteger('total_referrals')->default(0);
            $table->unsignedInteger('total_view')->default(0);
            $table->json('earnings_summary')->nullable();
            $table->json('payout_details')->nullable();
            $table->json('active_plans')->nullable();
            $table->string('status')->default('pending');
            $table->timestamp('joined_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('my_scores');
    }
};