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
        if (!Schema::hasColumn('groupes', 'sujet_id')) {
            Schema::table('groupes', function (Blueprint $table) {
                $table->foreignId('sujet_id')->nullable()->constrained('sujets')->onDelete('set null');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('groupes', 'sujet_id')) {
            Schema::table('groupes', function (Blueprint $table) {
                $table->dropForeign(['sujet_id']);
                $table->dropColumn('sujet_id');
            });
        }
    }
};