<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->string('referer', 500)->nullable();
            // direct | organic | social | referral | paid | internal
            $table->string('source', 20)->nullable()->index();
            $table->string('utm_source')->nullable();
            $table->string('utm_medium')->nullable();
            $table->string('utm_campaign')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('visits', function (Blueprint $table) {
            $table->dropIndex(['source']);
            $table->dropColumn(['referer', 'source', 'utm_source', 'utm_medium', 'utm_campaign']);
        });
    }
};
