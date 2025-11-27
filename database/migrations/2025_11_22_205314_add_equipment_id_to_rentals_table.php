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
    Schema::table('rentals', function (Blueprint $table) {
        if (!Schema::hasColumn('rentals', 'equipment_id')) {
            $table->unsignedBigInteger('equipment_id')->after('user_id');
        }
    });
}

public function down()
{
    Schema::table('rentals', function (Blueprint $table) {
        if (Schema::hasColumn('rentals', 'equipment_id')) {
            $table->dropColumn('equipment_id');
        }
    });
}

};
