<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
public function up()
{
    Schema::table('payments', function (Blueprint $table) {
        if (Schema::hasColumn('payments', 'metode')) {
            $table->renameColumn('metode', 'payment_type');
        }
    });
}

public function down()
{
    Schema::table('payments', function (Blueprint $table) {
        if (Schema::hasColumn('payments', 'payment_type')) {
            $table->renameColumn('payment_type', 'metode');
        }
    });
}
};
