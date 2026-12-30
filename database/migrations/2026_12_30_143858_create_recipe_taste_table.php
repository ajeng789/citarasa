
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recipe_taste', function (Blueprint $table) {
            $table->id();

            $table->foreignId('recipe_id')
                ->constrained('recipes')
                ->cascadeOnDelete();

            $table->foreignId('taste_id')
                ->constrained('tastes')
                ->cascadeOnDelete();

            $table->unique(['recipe_id', 'taste_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recipe_taste');
    }
};
