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
        Schema::create('d_t_landing_bookings', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id');
            $table->integer('package_id');
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->date('booking_date')->nullable();
            $table->date('booking_date_end')->nullable();
            // $table->integer('time_start');
            $table->time('time_start')->nullable();
            $table->time('time_end')->nullable();
            $table->integer('payment')->nullable();
            $table->integer('payment_method')->nullable();
            $table->text('payment_invoice')->nullable();
            $table->text('additional_requests')->nullable();
            $table->text('name_fg')->nullable();
            $table->integer('viewed_by_admin')->default(0);
            $table->integer('process')->default(0);
            $table->text('link')->nullable();
            $table->integer('status')->default(0);
            $table->boolean('all_day')->nullable();
            $table->integer('deleted')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('d_t_landing_bookings');
    }
};
