<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Segunda foto de la petición (opcional)
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('peticiones', function (Blueprint $table) {
            $table->string('imagen2')->nullable()->after('imagen');
        });
    }

    public function down(): void
    {
        Schema::table('peticiones', function (Blueprint $table) {
            $table->dropColumn('imagen2');
        });
    }
};
