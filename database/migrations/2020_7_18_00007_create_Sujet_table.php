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
    Schema::create('sujets', function (Blueprint $table) {
        $table->id();
        $table->string('titre');
        $table->text('description')->nullable();
        $table->string('status')->default('disponible'); 
        $table->string('type')->nullable(); 
        $table->string('niveau')->nullable(); 
        $table->string('mot_cle')->nullable(); 
        $table->date('date_limite')->nullable(); 
        $table->foreignId('user_id')->nullable()->constrained('users')->onDelete('cascade');
        
        // Ajout direct de encadrant_id ici !
        $table->foreignId('encadrant_id')->nullable()->constrained('users')->onDelete('cascade');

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
        Schema::dropIfExists('sujets');
    }
};