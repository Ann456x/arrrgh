<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear la tabla de usuarios estándar
        Schema::create('users', function (Blueprint $columna) {
            $columna->id();
            $columna->string('name');
            $columna->string('email')->unique();
            $columna->timestamp('email_verified_at')->nullable();
            $columna->string('password');
            $columna->rememberToken();
            $columna->timestamps();
        });

        // 2. FORZAR la inserción de Aníbal y Víctor directamente aquí
        DB::table('users')->insert([
            [
                'name' => 'Anibal',
                'email' => 'anibal@tecsup.edu.pe',
                'password' => Hash::make('123456'), // Contraseña blindada
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Victor',
                'email' => 'victor@tecsup.edu.pe',
                'password' => Hash::make('123456'),
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};