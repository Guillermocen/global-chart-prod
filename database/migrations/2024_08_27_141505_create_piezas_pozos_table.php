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
        Schema::create('piezas_pozos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pozo_id')->constrained();

            $table->string('tipo_pieza', 50)->nullable();
            $table->string('marca', 50)->nullable();
            $table->string('modelo', 50)->nullable();
            $table->string('serial', 50)->nullable()->unique();

            $table->string('potencia', 50)->nullable();
            $table->string('caudal', 50)->nullable();

            $table->string('condicion', 50)->nullable();
            $table->string('proveedor', 50)->nullable();

            $table->timestamp('fecha_instalacion')->nullable();
            $table->timestamp('fecha_averia')->nullable();
            $table->text('observacion')->nullable();

            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->unsignedBigInteger('deleted_by')->nullable();

            $table->timestamp('created_at')->default(now());
            $table->timestamp('updated_at')->default(now());
            $table->timestamp('deleted_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pieza_pozos');
    }
};
