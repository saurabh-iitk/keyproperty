<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatetProfleTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profile_setting', function (Blueprint $table) {
            $table->id();
            $table->string('site_tile');
            $table->string('site_desc');
            $table->string('icon');
            $table->string('facebook');
            $table->string('twitter');
            $table->string('instagram');
            $table->string('logo');
            $table->string('logo_tranparent');
            $table->string('icon');
            $table->string('contact_banner');
            $table->string('whatsapp');
            $table->string('email');
            $table->string('contact');
            $table->string('contact_name');
            $table->timestamps('updated_at');
            $table->timestamps('deleted_at');
            $table->timestamps('created_at');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('profile_setting');
    }
}
