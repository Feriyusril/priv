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
        Schema::create('attendances', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('job_site_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['check_in', 'check_out']);
            $table->timestamp('timestamp');
            $table->string('timezone')->default('Asia/Jakarta');
            $table->decimal('latitude', 10, 8);
            $table->decimal('longitude', 11, 8);
            $table->integer('accuracy')->nullable(); // GPS accuracy in meters
            $table->decimal('distance_from_site', 8, 2)->nullable(); // Distance in meters
            $table->enum('method', ['gps', 'qr', 'manual'])->default('gps');
            $table->string('photo_url')->nullable();
            $table->text('notes')->nullable();
            $table->json('device_info')->nullable(); // Device information
            $table->string('ip_address')->nullable();
            $table->enum('status', ['valid', 'invalid', 'pending_review'])->default('valid');
            $table->text('validation_notes')->nullable();
            $table->foreignId('validated_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('validated_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'timestamp']);
            $table->index(['job_site_id', 'timestamp']);
            $table->index(['type', 'timestamp']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
