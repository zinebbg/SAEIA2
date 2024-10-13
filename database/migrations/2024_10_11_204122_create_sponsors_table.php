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
            $table->id(); // Automatically creates an 'id' column as the primary key
            $table->string('nom'); // Name
            $table->string('prenom'); // Surname
            $table->string('entreprise'); // Company
            $table->string('titre_emploi'); // Job title
            $table->string('email')->unique(); // Email address
            $table->string('numero_tel'); // Phone number
            $table->string('type_sponsoring'); // Type of sponsorship
            $table->string('photo_de_virement'); // Photo of the transfer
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
