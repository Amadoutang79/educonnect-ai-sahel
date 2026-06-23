<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'enseignant', 'eleve'])->default('eleve')->after('email');
            // Si vous avez aussi besoin de ecole_id pour l'admin
            // $table->foreignId('ecole_id')->nullable()->constrained();
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            // $table->dropForeign(['ecole_id']);
            // $table->dropColumn('ecole_id');
        });
    }
};