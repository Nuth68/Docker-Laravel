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
        Schema::create('products', function (Blueprint $table) {
            $table->id();

            $table->string('name');

            // FIX: bigInter → bigInteger, unsignd → unsigned
            $table->unsignedBigInteger('category_id');

            $table->double('pricing');

            // FIX: descripion → description
            $table->text('description')->nullable();

            // FIX: jsonb is PostgreSQL only → use json
            $table->json('images')->nullable();

            $table->timestamps();

            // FIX: foreign key syntax + semicolon
            $table->foreign('category_id')
                  ->references('id')
                  ->on('categories')
                  ->onDelete('cascade');
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
