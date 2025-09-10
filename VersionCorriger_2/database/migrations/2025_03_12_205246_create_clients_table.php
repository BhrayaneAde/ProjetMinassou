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
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->unique()->nullable();
            $table->string('phone')->unique();
            $table->enum('genre',['M','F']);
            $table->date('naissance');
            $table->string('lieu');
            $table->string('ville');
            $table->string('quartier');
            $table->string('npi')->unique();
            $table->string('password');
            $table->string('bgcolor');
            $table->string('photo')->nullable();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
