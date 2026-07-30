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
        Schema::create('livrables', function (Blueprint $table) {
    $table->id();
    $table->string('titre');
    $table->text('description')->nullable();
    $table->string('fichier_path'); // Chemin du fichier stocké
    $table->enum('statut', ['depose', 'valide', 'refuse', 'bloque'])->default('depose');
    $table->text('commentaire_encadrant')->nullable();
    $table->foreignId('groupe_id')->constrained('groupes')->onDelete('cascade');
    $table->foreignId('etudiant_id')->constrained('users')->onDelete('cascade');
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
        Schema::dropIfExists('Livrable');
    }
};