<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->text('admin_notes')->nullable()->after('status');
            $table->timestamp('validated_at')->nullable()->after('admin_notes');
            $table->unsignedBigInteger('validated_by')->nullable()->after('validated_at');
            
            $table->foreign('validated_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropForeign(['validated_by']);
            $table->dropColumn(['admin_notes', 'validated_at', 'validated_by']);
        });
    }
};