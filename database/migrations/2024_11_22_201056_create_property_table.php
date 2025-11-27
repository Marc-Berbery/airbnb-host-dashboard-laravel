<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePropertyTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('properties', function (Blueprint $table) {
            $table->id(); // Primary key
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Foreign key to users table
            $table->string('name'); // Property name
            $table->string('location')->nullable(); // Property location
            $table->decimal('latitude', 10, 8)->nullable(); // Latitude for map integration
            $table->decimal('longitude', 11, 8)->nullable(); // Longitude for map integration
            $table->text('description'); // Detailed description
            $table->decimal('price', 10, 2); // Base price per night
            $table->decimal('cleaning_fee', 10, 2)->nullable(); // Optional cleaning fee
            $table->decimal('security_deposit', 10, 2)->nullable(); // Optional security deposit
            $table->text('amenities')->nullable(); // List of amenities (e.g., Wi-Fi, parking)
            $table->boolean('pet_friendly')->default(false); // Is the property pet-friendly?
            $table->boolean('smoking_allowed')->default(false); // Is smoking allowed?
            $table->string('cancellation_policy')->default('flexible'); // Cancellation policy: flexible, moderate, strict
            $table->integer('max_guests')->unsigned(); // Maximum number of guests
            $table->timestamps(); // Created at and updated at timestamps
            $table->softDeletes(); // Deleted at timestamp for soft deletes
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('properties');
    }
}
