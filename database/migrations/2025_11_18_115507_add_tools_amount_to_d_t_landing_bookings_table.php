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
        Schema::table('d_t_landing_bookings', function (Blueprint $table) {
            $table->string('amount')->nullable()->after('all_day');
            $table->string('amount_image')->nullable()->after('amount');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('d_t_landing_bookings', function (Blueprint $table) {
            //
        });
    }
};
