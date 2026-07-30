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
        Schema::table('groupes', function (Blueprint $table) {
            // Ajoute sujet_id (clé étrangère vers la table sujets)
            $table->foreignId('sujet_id')->nullable()->constrained('sujets')->onDelete('set null');

            // Ajoute encadrant_id (clé étrangère vers la table users)
            $table->foreignId('encadrant_id')->nullable()->constrained('users')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('groupes', function (Blueprint $table) {
            $table->dropForeign(['sujet_id']);
            $table->dropColumn('sujet_id');

            $table->dropForeign(['encadrant_id']);
            $table->dropColumn('encadrant_id');
        });
    }
};