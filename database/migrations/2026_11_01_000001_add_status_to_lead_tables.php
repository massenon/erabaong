<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            $table->string('status', 20)->default('new')->index();
            $table->timestamp('handled_at')->nullable();
            $table->string('source_url')->nullable();
        });

        foreach (['initiations', 'guidance_requests'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->string('status', 20)->default('new')->index();
                $table->timestamp('handled_at')->nullable();
            });
        }

        // Les demandes de visite avaient déjà un statut ('pending') : on l'aligne sur les autres demandes.
        Schema::table('visit_requests', function (Blueprint $table) {
            $table->timestamp('handled_at')->nullable();
        });
        DB::table('visit_requests')->where('status', 'pending')->update(['status' => 'new']);
        Schema::table('visit_requests', function (Blueprint $table) {
            $table->string('status', 20)->default('new')->change();
        });
    }

    public function down(): void
    {
        Schema::table('visit_requests', function (Blueprint $table) {
            $table->dropColumn('handled_at');
        });
        DB::table('visit_requests')->where('status', 'new')->update(['status' => 'pending']);
        Schema::table('visit_requests', function (Blueprint $table) {
            $table->string('status')->default('pending')->change();
        });

        foreach (['initiations', 'guidance_requests'] as $name) {
            Schema::table($name, function (Blueprint $table) {
                $table->dropIndex(['status']);
                $table->dropColumn(['status', 'handled_at']);
            });
        }

        Schema::table('contact_messages', function (Blueprint $table) {
            $table->dropIndex(['status']);
            $table->dropColumn(['status', 'handled_at', 'source_url']);
        });
    }
};
