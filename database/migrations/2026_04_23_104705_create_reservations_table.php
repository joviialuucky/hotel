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
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->integer("guest_id");
            $table->integer("room_id");
            $table->date("check_in_date");
            $table->date("check_out_date");
            $table->integer("num_nights");
            $table->decimal("total_amount", 10,2);
            $table->enum("status",["completed","pending","cancelled"]);
            $table->text("special_requests");
            $table->timestamps();
           
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
