<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            if (!Schema::hasColumn('paiements', 'epargne_id')) {
                $table->unsignedBigInteger('epargne_id')->nullable()->after('assurance_id');
                $table->foreign('epargne_id')->references('id')->on('epargnes')->onDelete('set null');
            }
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            if (Schema::hasColumn('paiements', 'epargne_id')) {
                $table->dropForeign(['epargne_id']);
                $table->dropColumn('epargne_id');
            }
        });
    }
};
