<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('cursos', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->integer('anio');
            $t->timestamps();
        });
        Schema::create('estudiantes', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('documento')->unique();
            $t->date('fecha_nacimiento')->nullable();
            $t->string('acudiente')->nullable();
            $t->string('telefono')->nullable();
            $t->foreignId('curso_id')->constrained('cursos')->cascadeOnDelete();
            $t->timestamps();
        });
        Schema::create('materias', function (Blueprint $t) {
            $t->id();
            $t->string('nombre');
            $t->string('docente')->nullable();
            $t->timestamps();
        });
        Schema::create('notas', function (Blueprint $t) {
            $t->id();
            $t->foreignId('estudiante_id')->constrained()->cascadeOnDelete();
            $t->foreignId('materia_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('periodo');
            $t->decimal('valor', 3, 1);
            $t->timestamps();
        });
        Schema::create('asistencias', function (Blueprint $t) {
            $t->id();
            $t->foreignId('estudiante_id')->constrained()->cascadeOnDelete();
            $t->date('fecha');
            $t->boolean('presente')->default(true);
            $t->timestamps();
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('asistencias');
        Schema::dropIfExists('notas');
        Schema::dropIfExists('materias');
        Schema::dropIfExists('estudiantes');
        Schema::dropIfExists('cursos');
    }
};
