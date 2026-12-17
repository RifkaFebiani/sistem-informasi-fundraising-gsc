<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->string('transaction_number', 50)->unique()->index();
            $table->string('tracking_token', 64)->unique()->index();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('bank_account_id')->nullable()->constrained('bank_accounts')->nullOnDelete();
            $table->string('donor_name');
            $table->boolean('is_anonymous')->default(false);
            $table->string('donor_phone', 30);
            $table->text('donor_address')->nullable();
            $table->unsignedBigInteger('amount');
            $table->text('notes')->nullable();
            $table->enum('status', [
                'pending_payment',
                'pending_verification',
                'verified',
                'action_needed',
                'cancelled'
            ])->default('pending_payment')->index();
            $table->string('proof_file')->nullable();
            $table->timestamp('proof_uploaded_at')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->text('verification_notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
