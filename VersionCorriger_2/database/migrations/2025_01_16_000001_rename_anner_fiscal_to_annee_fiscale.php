<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('assurances', 'annerFiscal')) {
            Schema::table('assurances', function (Blueprint $table) {
                $table->string('anneeFiscale')->nullable()->after('immatricule');
            });
            
            DB::statement('UPDATE assurances SET anneeFiscale = annerFiscal');
            
            Schema::table('assurances', function (Blueprint $table) {
                $table->dropColumn('annerFiscal');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('assurances', 'anneeFiscale')) {
            Schema::table('assurances', function (Blueprint $table) {
                $table->string('annerFiscal')->nullable()->after('immatricule');
            });
            
            DB::statement('UPDATE assurances SET annerFiscal = anneeFiscale');
            
            Schema::table('assurances', function (Blueprint $table) {
                $table->dropColumn('anneeFiscale');
            });
        }
    }
};