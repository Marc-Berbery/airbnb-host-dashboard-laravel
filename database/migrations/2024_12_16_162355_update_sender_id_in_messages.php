<?php


use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateSenderIdInMessages extends Migration
{
    public function up()
    {
        Schema::table('messages', function (Blueprint $table) {
            // Update sender_id to be boolean-like (0 or 1)
            $table->unsignedTinyInteger('sender_id')->default(0)->change();
        });
    }

    public function down()
    {
        Schema::table('messages', function (Blueprint $table) {
            // Revert to the previous sender_id if necessary
            $table->unsignedBigInteger('sender_id')->change();
        });
    }
}

