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
        Schema::create('assurances', function (Blueprint $table) {
            $table->id();
            $table->string('code');
            $table->foreignId('client_id')->constrained('clients')->onDelete('cascade');
            $table->foreignId('categorie_id')->constrained('categories')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('type');
            $table->string('caburant');
            $table->string('puissance');
            $table->enum('duree',['1MOIS','2MOIS','3MOIS','6MOIS','1ANS','5JOURS','10JOURS','20JOURS']);
            $table->string('immatricule');
            $table->string('annerFiscal');
            $table->string('echeance');
            $table->string('method_epargne');
            $table->string('montant');
            $table->enum('status',['enCours','solder','valider','bloquer']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assurances');
    }
};
