<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('product_models', function (Blueprint $table) {
            $table->id();
            $table->string('modal_name');
            $table->string('product_code');
            $table->string('body_material');
            $table->string('cover_material');
            $table->string('cover_bolt_material');
            $table->string('cartridge_material');
            $table->string('supporting_bolt_size');
            $table->string('o_ring_material');
            $table->string('suction_flange');
            $table->string('discharge_flange');
            $table->string('flange_rating');
            $table->string('no_pressure_ports');
            $table->string('drain_plug');
            $table->string('pressure_ports');
            $table->string('A');
            $table->string('B');
            $table->string('C');
            $table->string('D');
            $table->string('E');
            $table->string('weight');
            $table->string('perforation_d');
            $table->string('pitch_p');
            $table->string('porous_ratio');
            $table->string('surface');
            $table->string('cv_single_layer');
            $table->string('cv_secondary_layer');
            $table->string('pressure');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_models');
    }
};
