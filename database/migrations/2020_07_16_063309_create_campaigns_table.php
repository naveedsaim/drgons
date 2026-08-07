<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCampaignsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('campaigns', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->integer('user_id' );
            $table->integer('group_id');
            $table->string('title', 100 );
            $table->string('from_numbers', 255);
            $table->text('message_body');
            $table->string('status', 15)->nullable();
            $table->integer('total_sent')->nullable();
            $table->integer('total_failed')->nullable();
            $table->integer('total_delivered')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('campaigns');
    }
}
