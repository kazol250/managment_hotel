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
        Schema::create('room_booking_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('floor_id');
            $table->unsignedBigInteger('room_id');
            $table->string('room_number');
            $table->string('image');
            $table->string('roomprice');
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone');
            $table->integer('nid');
            $table->integer('division_id');
            $table->integer('district_id');
            $table->integer('thana_id');
            $table->string('pay_cash_in')->nullable();
            $table->string('pay_online')->nullable();
            $table->decimal('payment_amount', 12, 2)->nullable()->default(0);            
            $table->date('check_in');
            $table->date('check_out');
            $table->string('status')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('room_booking_histories');
    }
};
