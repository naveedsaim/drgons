<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGhlWebhooksTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ghl_webhooks', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('location_id');
            $table->text('url');
            $table->string('app_id');
            $table->timestamps();

            $table->unique(['location_id', 'app_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('ghl_webhooks');
    }
}
