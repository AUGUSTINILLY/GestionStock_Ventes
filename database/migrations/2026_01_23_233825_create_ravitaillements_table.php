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
        Schema::create('ravitaillements', function (Blueprint $table) {
            $table->id();
            $table->string('fournisseur');
            $table->string('numeroFournisseur')->nullable();
            $table->integer('total');
            $table->date('date_ravitaillement');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ravitaillements');
    }
};
