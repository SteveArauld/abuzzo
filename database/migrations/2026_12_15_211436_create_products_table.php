<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug');
            $table->string('sku')->nullable();
            $table->string('brand')->nullable();
            $table->unsignedInteger('price_gross_cents')->nullable();
            $table->unsignedInteger('price_net_cents')->nullable();
            $table->decimal('tax_rate', 5, 2)->nullable();
            $table->char('currency', 3)->default('EUR');
            $table->text('description')->nullable();
            $table->text('technical_notes')->nullable();
            $table->string('power')->nullable();
            $table->string('dimensions')->nullable();
            $table->string('weight')->nullable();
            $table->string('work_capacity')->nullable();
            $table->string('motorization')->nullable();
            $table->string('power_supply')->nullable();
            $table->string('availability');
            $table->string('sale_mode');
            $table->string('warranty')->nullable();
            $table->text('delivery_note')->nullable();
            $table->string('documentation_path')->nullable();
            $table->string('seo_title')->nullable();
            $table->text('seo_description')->nullable();
            $table->boolean('is_published')->default(false);
            $table->timestamps();

            $table->unique(['category_id', 'slug']);
            $table->index(['category_id', 'is_published']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
