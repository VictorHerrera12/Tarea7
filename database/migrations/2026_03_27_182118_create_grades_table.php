<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateGradesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('grades', function (Blueprint $table) {
    $table->id();

    $table->unsignedBigInteger('subject_id'); // relacion

    $table->string('tipo'); // tarea, examen, etc
    $table->float('calificacion');
    $table->date('fecha');
    $table->text('observaciones')->nullable();

    $table->timestamps();

    $table->foreign('subject_id')->references('id')->on('subjects')->onDelete('cascade');
});
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('grades');
    }
}
