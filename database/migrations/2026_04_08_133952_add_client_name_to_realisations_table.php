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
        // client_name is already in the and base migration
        /*
        Schema::table('realisations', function (Blueprint $table) {
            $table->string('client_name')->nullable()->after('title_en');
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        /*
        Schema::table('realisations', function (Blueprint $table) {
            $table->dropColumn('client_name');
        });
        */
    }
};
