<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reports', function (Blueprint $table) {
            $table->id();
            $table->string('code', 25)->unique();
            $table->string('title', 180);
            $table->text('description');
            $table->foreignId('category_id')->constrained('categories')->restrictOnDelete();
            $table->foreignId('sector_id')->constrained('sectors')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('responsible_entity_id')->nullable()->constrained('responsible_entities')->nullOnDelete();
            $table->string('address_reference', 255);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_public')->default(true)->index();
            $table->boolean('show_exact_location')->default(false);
            $table->string('priority', 20)->default('media')->index();
            $table->string('status', 30)->default('pendiente')->index();
            $table->text('observations')->nullable();
            $table->timestamp('reported_at')->useCurrent()->index();
            $table->timestamp('resolved_at')->nullable();
            $table->foreignId('resolved_confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['category_id', 'status']);
            $table->index(['sector_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
