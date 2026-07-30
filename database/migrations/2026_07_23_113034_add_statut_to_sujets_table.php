<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('sujets', function (Blueprint $table) {
            // Ajoute la colonne statut avec 'disponible' par défaut
            $table->string('statut')->default('disponible')->after('titre');
        });
    }

    public function down()
    {
        Schema::table('sujets', function (Blueprint $table) {
            $table->dropColumn('statut');
        });
    }
};