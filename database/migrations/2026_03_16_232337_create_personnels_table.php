<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personnels', function (Blueprint $table) {
            $table->id();
            $table->string('prenom')->nullable();
            $table->string('nom')->nullable();
            $table->string('dateNaissance')->nullable();
            $table->string('lieuNaissance')->nullable();
            $table->string('sexe')->nullable();
            $table->string('indicatifPays')->nullable();
            $table->string('numTel')->nullable();
            $table->string('numW')->nullable();
            $table->string('addMail')->unique();
            $table->string('nationalite')->nullable();
            $table->string('diplome')->nullable();
            $table->string('certificat')->nullable();
            $table->string('categorie_id')->nullable();
            $table->string('cycle_id')->nullable();
            $table->string('id_atlas')->nullable();
            $table->string('zone_residence')->nullable();      
            $table->string('situation_handicap')->nullable();  
            $table->boolean('formulaire_complete')->default(false);
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personnels');
    }
};