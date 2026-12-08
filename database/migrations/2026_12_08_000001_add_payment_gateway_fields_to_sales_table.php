<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->string('payment_status')->default('paid')->after('payment_method'); // paid, pending, failed, expired
            $table->string('snap_token')->nullable()->after('payment_status');
            $table->string('payment_reference')->nullable()->after('snap_token');
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['payment_status', 'snap_token', 'payment_reference']);
        });
    }
};
