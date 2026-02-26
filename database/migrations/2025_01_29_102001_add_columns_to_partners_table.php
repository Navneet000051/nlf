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
        Schema::table('partners', function (Blueprint $table) {
            $table->string('heading')->nullable();
            $table->string('subheading')->nullable();
            $table->string('image')->nullable();
            $table->boolean('status')->default(1);
            $table->integer('position_by')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('partners', function (Blueprint $table) {
           $table->dropColumn(['heading', 'subheading', 'image', 'status', 'position_by']);
        });
    }
};
