<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();

            // Related Sale
            $table->foreignId('sale_id')
                ->constrained()
                ->restrictOnDelete();

            // Payment Information
            $table->string('receipt_number')->unique();

            $table->decimal('amount', 10, 2);

            $table->enum('payment_method', [
                'cash',
                'upi',
                'bank_transfer',
                'card',
                'other',
            ]);

            $table->string('reference_number')->nullable();

            $table->dateTime('payment_date');

            $table->text('notes')->nullable();

            $table->timestamps();

            // Indexes
            $table->index(['sale_id', 'payment_date']);
            $table->index('payment_method');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
