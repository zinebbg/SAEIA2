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
        Schema::create('sponsor', function (Blueprint $table) {
            $table->id(); // Auto-incrementing ID
            $table->string('nom');
            $table->string('prenom');
            $table->string('titre_emploi');
            $table->string('email')->unique(); // Unique email address
            $table->string('numero_tel');
            $table->string('photo_de_virement');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('sponsors');
    }
};
