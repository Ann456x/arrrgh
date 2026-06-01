<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Crear tabla de géneros
        Schema::create('generos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion');
            $table->timestamps();
        });

        // 2. Crear tabla de libros
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor');
            $table->integer('anio');
            $table->decimal('precio', 8, 2);
            $table->string('portada');
            $table->foreignId('genero_id')->constrained('generos')->onDelete('cascade');
            $table->timestamps();
        });

        // 3. MANDATORIO: Insertar los Géneros directamente aquí
        $generoFantasia = DB::table('generos')->insertGetId([
            'nombre' => 'Fantasía Épica',
            'descripcion' => 'Novelas de mundos imaginarios, magia y aventuras legendarias.',
            'created_at' => now(), 'updated_at' => now()
        ]);

        $generoHorror = DB::table('generos')->insertGetId([
            'nombre' => 'Horror Psicológico',
            'descripcion' => 'Relatos diseñados para evocar miedo, suspenso y tensiones mentales profundas.',
            'created_at' => now(), 'updated_at' => now()
        ]);

        // 4. MANDATORIO: Insertar los Libros directamente aquí
        DB::table('libros')->insert([
            [
                'titulo' => 'El Señor de los Anillos',
                'autor' => 'J.R.R. Tolkien',
                'anio' => 1954,
                'precio' => 89.90,
                'portada' => 'https://images.unsplash.com/photo-1543002588-bfa74002ed7e?q=80&w=400',
                'genero_id' => $generoFantasia,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'titulo' => 'Harry Potter y la Piedra Filosofal',
                'autor' => 'J.K. Rowling',
                'anio' => 1997,
                'precio' => 65.00,
                'portada' => 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?q=80&w=400',
                'genero_id' => $generoFantasia,
                'created_at' => now(), 'updated_at' => now()
            ],
            [
                'titulo' => 'El Resplandor',
                'autor' => 'Stephen King',
                'anio' => 1977,
                'precio' => 75.00,
                'portada' => 'https://images.unsplash.com/photo-1512820790803-83ca734da794?q=80&w=400',
                'genero_id' => $generoHorror,
                'created_at' => now(), 'updated_at' => now()
            ]
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('libros');
        Schema::dropIfExists('generos');
    }
};