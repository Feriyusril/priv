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
        Schema::create('materials', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->enum('category', ['grass', 'sand', 'granule', 'adhesive', 'equipment', 'lighting', 'drainage']);
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->text('specifications')->nullable();
            $table->string('unit'); // meter, kg, pcs, etc
            $table->decimal('price', 12, 2)->nullable();
            $table->string('image_url')->nullable();
            $table->json('features')->nullable(); // Array of features
            $table->text('installation_notes')->nullable();
            $table->text('maintenance_notes')->nullable();
            $table->integer('warranty_months')->nullable();
            $table->boolean('available')->default(true);
            $table->boolean('featured')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category', 'available']);
            $table->index(['featured', 'sort_order']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('materials');
    }
};
