<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AdjustBookingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rename 'user_id' to 'client_id'
            if (Schema::hasColumn('bookings', 'user_id') && !Schema::hasColumn('bookings', 'client_id')) {
                $table->renameColumn('user_id', 'client_id');
            }

            // Add 'status' column if it doesn't already exist
            if (!Schema::hasColumn('bookings', 'status')) {
                $table->string('status')->default('pending')->after('end_date');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            // Rename 'client_id' back to 'user_id'
            if (Schema::hasColumn('bookings', 'client_id')) {
                $table->renameColumn('client_id', 'user_id');
            }

            // Drop the 'status' column
            if (Schema::hasColumn('bookings', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
}
