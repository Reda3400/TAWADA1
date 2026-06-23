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
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('trip_id')->constrained()->onDelete('cascade');
            $table->foreignId('city_id')->constrained()->onDelete('cascade');
            $table->integer('day_number');
            $table->string('time_of_day'); // morning, afternoon, evening
            $table->string('item_type'); // hotel, restaurant, activity, transport
            $table->unsignedBigInteger('item_id'); // morphable or just generic
            $table->text('description')->nullable();
            $table->decimal('cost_estimate', 10, 2)->nullable();
            $table->integer('travel_time_minutes')->nullable();
            $table->timestamps();
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itineraries');
    }
};
