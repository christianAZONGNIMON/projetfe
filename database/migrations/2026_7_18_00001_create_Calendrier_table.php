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
        Schema::create('Calendrier', function (Blueprint $table) {
            $table->id();
            
            $table->string('titre'); 
            $table->string('type_event')->nullable(); 
            $table->text('description')->nullable(); 
            $table->dateTime('date_deb'); 
            $table->dateTime('date_event')->nullable(); 
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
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
        Schema::dropIfExists('Calendrier');
    }
};