<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Création de la table classes
        Schema::create('classes', function (Blueprint $table) {
            $table->id();
            $table->string('nom')->unique();
            $table->string('niveau')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        // Ajout de la colonne classe_id à la table users
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('classe_id')->nullable()->constrained('classes');
        });
    }

    public function down(): void
    {
        // Supprimer d'abord la clé étrangère et la colonne dans users
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['classe_id']);
            $table->dropColumn('classe_id');
        });

        // Puis supprimer la table classes
        Schema::dropIfExists('classes');
    }
};