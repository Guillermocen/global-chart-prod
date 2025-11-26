<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // $table->foreignId('departamento_id')->constrained();
            // $table->foreignId('gerencia_id')->constrained();

            $table->string('nombre1', 20);
            $table->string('nombre2', 20)->nullable();
            $table->string('apellido1', 20)->nullable();
            $table->string('apellido2', 20)->nullable();
            // $table->enum('nacionalidad', ['Venezolano', 'Extranjero'])->default('Venezolano');
            // $table->string('cedula', 20)->unique();
            // $table->date('fecha_nac');
            // $table->enum('sexo', ['Masculino', 'Femenino'])->default('Masculino');

            $table->string('usuario', 20)->unique();
            // $table->string('email', 40)->unique();
            $table->string('password');

            $table->string('foto', 100)->nullable();

            // $table->string('num_pasaporte', 20)->nullable();
            // $table->date('fecha_venc_pasaporte')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamp('deleted_at')->nullable();
            $table->timestamp('created_at')->default(now());
            $table->timestamp('updated_at')->default(now());
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
