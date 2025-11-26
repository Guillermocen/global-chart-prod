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
        Schema::create('macollas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('distrito_id')->constrained();


            $table->string('nombre', 50)->unique();
            $table->string('alias', 50)->nullable();

            $table->integer('cant_pozos')->nullable();
            $table->string('longitud', 50)->nullable();
            $table->string('latitud', 50)->nullable();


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
        Schema::dropIfExists('macollas');
    }
};
