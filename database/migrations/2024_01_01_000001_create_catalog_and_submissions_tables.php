<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('type', ['handmade', 'snack'])->index();
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('product_submissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('worker_id')->constrained('users')->cascadeOnDelete();
            $table->enum('product_type', ['handmade', 'snack'])->index();
            $table->string('proposed_name');
            $table->text('proposed_description');
            $table->foreignId('proposed_category_id')->nullable()->constrained('categories')->nullOnDelete();
            $table->decimal('proposed_price', 15, 2);
            $table->integer('proposed_minimum_quantity')->nullable();
            $table->string('proposed_production_time')->nullable();
            $table->string('proposed_photo_path')->nullable();
            $table->string('proposed_photo_mime', 50)->nullable();
            $table->enum('status', ['PENDING_APPROVAL', 'APPROVED', 'REJECTED'])->default('PENDING_APPROVAL')->index();
            $table->foreignId('admin_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('rejection_reason')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('estimated_price', 15, 2);
            $table->integer('estimated_days')->default(3);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('photo_path')->nullable();
            $table->json('variation_options')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('submission_id')->nullable()->constrained('product_submissions')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('snacks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description');
            $table->decimal('estimated_price', 15, 2);
            $table->integer('min_quantity')->default(10);
            $table->boolean('is_available')->default(true);
            $table->boolean('is_active')->default(true);
            $table->string('photo_path')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('submission_id')->nullable()->constrained('product_submissions')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('snacks');
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_submissions');
        Schema::dropIfExists('categories');
    }
};

