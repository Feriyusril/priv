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
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('phone');
            $table->string('city');
            $table->enum('service_type', ['field_construction', 'materials', 'maintenance', 'consultation']);
            $table->text('message');
            $table->enum('status', ['new', 'contacted', 'qualified', 'proposal_sent', 'deal', 'lost'])->default('new');
            $table->text('notes')->nullable();
            $table->decimal('estimated_budget', 15, 2)->nullable();
            $table->date('expected_start_date')->nullable();
            $table->string('source')->default('website'); // website, referral, social_media, etc
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('contacted_at')->nullable();
            $table->timestamp('qualified_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'created_at']);
            $table->index(['assigned_to', 'status']);
            $table->index(['service_type', 'city']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('leads');
    }
};
