<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Accélère les agrégations du tableau de bord (visiteurs uniques, pages vues, top pages).
     */
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->index('created_at', 'visits_created_at_index');
            $table->index(['session_id', 'created_at'], 'visits_session_created_index');
            $table->index(['url', 'created_at'], 'visits_url_created_index');
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropIndex('visits_created_at_index');
            $table->dropIndex('visits_session_created_index');
            $table->dropIndex('visits_url_created_index');
        });
    }
};
