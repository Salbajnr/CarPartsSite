<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('price', 10, 2);
            $table->decimal('original_price', 10, 2)->nullable();
            $table->string('condition')->default('used'); // new|used
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('draft'); // active|sold|expired|draft
            $table->string('county')->nullable();
            $table->string('town')->nullable();
            $table->boolean('has_warranty')->default(false);
            $table->integer('warranty_months')->nullable();
            $table->boolean('has_delivery')->default(false);
            $table->unsignedBigInteger('views_count')->default(0);
            $table->string('part_number')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();

            $table->index(['status', 'published_at']);
            $table->index(['category_id', 'status']);
            $table->index(['user_id', 'status']);
            $table->index('is_featured');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
