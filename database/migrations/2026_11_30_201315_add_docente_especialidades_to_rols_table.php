<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $roles = [
            'Docente Música',
            'Docente Plástica',
            'Docente Folklore',
            'Docente Educación física',
        ];

        foreach ($roles as $rol) {
            DB::table('rols')->insertOrIgnore([
                'nombre' => $rol,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('rols')->whereIn('nombre', [
            'Docente Música',
            'Docente Plástica',
            'Docente Folklore',
            'Docente Educación física',
        ])->delete();
    }
};