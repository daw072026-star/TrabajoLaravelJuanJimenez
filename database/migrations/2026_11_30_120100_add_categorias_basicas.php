<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    private array $categorias = [
        'Animales', 'Comida y alimentación', 'Cultura', 'Deportes', 'Educación', 'Empleo',
        'Igualdad', 'Medio ambiente', 'Movilidad y transporte', 'Salud', 'Seguridad',
        'Tecnología', 'Turismo', 'Urbanismo y barrios', 'Vivienda',
    ];

    public function up(): void
    {
        foreach ($this->categorias as $nombre) {
            $existe = DB::table('categoria')->whereRaw('LOWER(nombre) = ?', [mb_strtolower($nombre)])->exists();
            if (! $existe) {
                DB::table('categoria')->insert(['nombre' => $nombre, 'created_at' => now(), 'updated_at' => now()]);
            }
        }
    }

    public function down(): void
    {
    }
};
