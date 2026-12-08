<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_anomalies', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // 'discount_anomaly', 'stock_adjustment_anomaly', 'high_quantity_anomaly', 'unusual_sale_value'
            $table->string('severity')->default('medium'); // 'low', 'medium', 'high'
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->string('reference_type')->nullable(); // 'sale', 'stock_movement'
            $table->string('title');
            $table->text('description');
            $table->decimal('anomaly_score', 5, 2)->default(0); // e.g. 0.85
            $table->string('status')->default('pending'); // 'pending', 'resolved', 'ignored'
            $table->text('resolution_notes')->nullable();
            $table->foreignId('resolved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('resolved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('prompt');
            $table->text('generated_sql')->nullable();
            $table->text('response_summary')->nullable();
            $table->string('execution_status')->default('success'); // 'success', 'warning', 'error'
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_logs');
        Schema::dropIfExists('ai_anomalies');
    }
};

