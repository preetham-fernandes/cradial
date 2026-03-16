<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tbl_home_edit', function (Blueprint $table) {
            $table->id();
            $table->string('headingtitle')->nullable();
            $table->text('home_slides')->nullable();
            $table->text('necklace_varient_icons')->nullable();
            $table->text('hd_charms_braclet_banner')->nullable();
            $table->text('beaded_braclet_banner')->nullable();
            $table->text('four_way_banner')->nullable();
            $table->text('about_founder_banner')->nullable();
            $table->text('shop_via_insta_banner')->nullable();
            $table->text('ending_banner')->nullable();
            $table->text('side_panel_banner')->nullable();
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
        Schema::dropIfExists('tbl_home_edit');
    }
};
