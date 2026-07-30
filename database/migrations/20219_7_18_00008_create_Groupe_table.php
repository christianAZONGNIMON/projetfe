<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Création de la table des groupes
        Schema::create('groupes', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->text('description')->nullable();
            $table->foreignId('chef_id')->constrained('users')->onDelete('cascade');
            $table->enum('statut', ['en_attente', 'verrouille'])->default('en_attente');
            $table->timestamps();
        });

        // 2. Ajout des colonnes groupe_id et invitation_groupe_id dans la table users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('groupe_id')->nullable()->constrained('groupes')->onDelete('set null');
            $table->foreignId('invitation_groupe_id')->nullable()->constrained('groupes')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['groupe_id']);
            $table->dropForeign(['invitation_groupe_id']);
            $table->dropColumn(['groupe_id', 'invitation_groupe_id']);
        });

        Schema::dropIfExists('groupes');
    }
};