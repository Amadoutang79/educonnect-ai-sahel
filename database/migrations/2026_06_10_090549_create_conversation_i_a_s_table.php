<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations_i_a_s', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained();
            $table->text('question');
            $table->text('reponse');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations_i_a_s');
    }
};