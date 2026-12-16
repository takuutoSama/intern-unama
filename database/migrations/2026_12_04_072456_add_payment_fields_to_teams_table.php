<?php

declare(strict_types=1);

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
        Schema::table('teams', function (Blueprint $table): void {
            $table->string('payment_method', 50)->nullable()->after('status');
            $table->string('payment_sender', 80)->nullable()->after('payment_method');
            $table->string('payment_proof')->nullable()->after('payment_sender');
            $table->timestamp('paid_at')->nullable()->after('payment_proof');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teams', function (Blueprint $table): void {
            $table->dropColumn(['payment_method', 'payment_sender', 'payment_proof', 'paid_at']);
        });
    }
};
