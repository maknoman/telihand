<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('payout_requests', function (Blueprint $table) {
            $table->id();

            // MUST MATCH users.id TYPE
            $table->unsignedInteger('user_id');
            $table
                ->foreign('user_id')
                ->references('id')
                ->on('users')
                ->cascadeOnDelete();

            $table->decimal('amount', 10, 2);
            $table->string('payment_method')->nullable();

            $table->enum('status', [
                'pending',
                'approved',
                'processed',
                'rejected'
            ])->default('pending');

            $table->timestamp('processed_at')->nullable();
            $table->text('notes')->nullable();
            $table->text('admin_notes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payout_requests');
    }
};
