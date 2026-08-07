<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGhlIntegrationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ghl_integrations', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('location_id')->unique();
            $table->text('access_token');
            $table->text('refresh_token');
            $table->string('user_type')->default('Location');
            $table->string('company_id')->nullable();
            $table->integer('expires_in')->nullable();
            $table->text('scope')->nullable();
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
        Schema::dropIfExists('ghl_integrations');
    }
}
