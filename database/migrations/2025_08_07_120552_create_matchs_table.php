<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('matchs', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date');
            $table->string('lieu');
            $table->foreignId('equipe_a_id')->constrained('equipes')->onDelete('cascade');
            $table->foreignId('equipe_b_id')->constrained('equipes')->onDelete('cascade');
            $table->integer('score_a')->default(0);
            $table->integer('score_b')->default(0);
            $table->enum('statut', ['prévu', 'en cours', 'terminé'])->default('prévu');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matchs');
    }
};
