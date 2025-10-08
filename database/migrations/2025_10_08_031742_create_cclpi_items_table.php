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
        Schema::create('cclpi_items', function (Blueprint $table) {
            $table->id();
            $table->string("name")->nullable();
            $table->string("serial_prod_no")->nullable();
            $table->string("description")->nullable();
            $table->string("released_to")->nullable();
            $table->string("assign_personnel")->nullable();
            $table->string("area")->nullable();
            $table->string("quantity")->nullable();
            $table->string("released_by")->nullable();
            $table->timestamp("date")->nullable();
            $table->string("comments")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cclpi_items');
    }
};
