<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            // Link to transaction and order
            $table->foreignId('transaction_id')->after('id')->constrained()->onDelete('cascade');
            $table->foreignId('order_id')->nullable()->after('transaction_id')->constrained()->onDelete('cascade');

            // Gateway details
            $table->string('external_id')->nullable()->after('provider'); // For Stripe/Paystack IDs
            $table->json('payload')->nullable()->after('status'); // To store raw API responses
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['transaction_id']);
            $table->dropForeign(['order_id']);
            $table->dropColumn(['transaction_id', 'order_id', 'external_id', 'payload']);
        });
    }
};
