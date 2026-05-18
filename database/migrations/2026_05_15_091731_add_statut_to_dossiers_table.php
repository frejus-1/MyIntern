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
        Schema::table('dossiers', function (Blueprint $table) {
            $table->enum('statut', ['en_attente', 'accepte', 'rejete'])
                ->default('en_attente')
                ->after('lettre_motivation');
            $table->text('motif_rejet')->nullable()->after('statut');
        });
    }

    public function down(): void
    {
        Schema::table('dossiers', function (Blueprint $table) {
            $table->dropColumn(['statut', 'motif_rejet']);
        });
    }
};
