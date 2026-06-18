<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up(): void
{
    Schema::create('cas', function (Blueprint $table) {
        $table->id();
        $table->string('naziv');
        $table->string('instruktor');
        $table->dateTime('datum_vrijeme');
        $table->integer('max_mjesta');
        $table->decimal('cijena', 8, 2);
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
        Schema::dropIfExists('cas');
    }
}
