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
        Schema::create('epargnes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assurance_id')->constrained('assurances')->onDelete('cascade');
            $table->decimal('montant',10, 2);
            $table->date('date_paiement');
            $table->enum('statuts',['en Attente','Payé','non Payé'])->default('en Attente');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('epargnes');
    }
};
