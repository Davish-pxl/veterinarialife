<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('citas', function (Blueprint $table) {

        $table->id();
        $table->string('mascota');
        $table->string('dueno');
        $table->date('fecha');
        $table->string('motivo');
        $table->timestamps();

    });
    }
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};
