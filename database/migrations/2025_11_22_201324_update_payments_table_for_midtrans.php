<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {

            if (!Schema::hasColumn('payments', 'order_id')) {
                $table->string('order_id')->unique()->after('rental_id');
            }

            if (!Schema::hasColumn('payments', 'payment_type')) {
                $table->string('payment_type')->nullable()->after('order_id');
            }

            if (!Schema::hasColumn('payments', 'provider')) {
                $table->string('provider')->nullable()->after('payment_type');
            }

            if (!Schema::hasColumn('payments', 'va_number')) {
                $table->string('va_number')->nullable()->after('provider');
            }

            if (!Schema::hasColumn('payments', 'qr_url')) {
                $table->string('qr_url')->nullable()->after('va_number');
            }

            if (!Schema::hasColumn('payments', 'qr_image')) {
                $table->string('qr_image')->nullable()->after('qr_url');
            }

            if (!Schema::hasColumn('payments', 'transaction_id')) {
                $table->string('transaction_id')->nullable()->after('qr_image');
            }

            if (!Schema::hasColumn('payments', 'gross_amount')) {
                $table->integer('gross_amount')->nullable()->after('transaction_id');
            }

            if (!Schema::hasColumn('payments', 'expiry_time')) {
                $table->timestamp('expiry_time')->nullable()->after('status');
            }
        });
    }

    public function down(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->dropColumn([
                'order_id',
                'payment_type',
                'provider',
                'va_number',
                'qr_url',
                'qr_image',
                'transaction_id',
                'gross_amount',
                'expiry_time'
            ]);
        });
    }
};
