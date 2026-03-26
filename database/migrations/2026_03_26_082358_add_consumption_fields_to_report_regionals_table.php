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
        Schema::table('report_regionals', function (Blueprint $table) {
            $table->string('valencia_consumo_cirion')->nullable()->after('detalle_valencia_servidor_vmix');
            $table->string('valencia_consumo_ofinet')->nullable()->after('valencia_consumo_cirion');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('report_regionals', function (Blueprint $table) {
            $table->dropColumn(['valencia_consumo_cirion', 'valencia_consumo_ofinet']);
        });
    }
};
