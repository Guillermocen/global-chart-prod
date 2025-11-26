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
        Schema::create('registro_pozos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pozo_id')->constrained();

            $table->integer('potencial_diario')->default(0);
            $table->integer('potencial_acumulado')->default(0);
            $table->boolean('is_active')->default(true);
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
        Schema::dropIfExists('registro_pozos');
    }
};
