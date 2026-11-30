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
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->nullable()->constrained('app_categories')->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('full_name')->nullable();
            $table->string('pj')->nullable();
            $table->string('link')->nullable();
            $table->string('guide_link')->nullable();
            $table->longText('latar_belakang')->nullable();
            $table->longText('proses_bisnis')->nullable();
            $table->string('badge_color')->default('#0284c7');
            $table->string('icon_style')->default('brand');
            $table->string('icon_image')->nullable();
            $table->text('icon_svg')->nullable();
            $table->string('type')->default('internal'); // internal, external
            $table->string('status')->default('active'); // active, template_development, maintenance
            $table->boolean('is_active')->default(true);
            $table->integer('order')->default(0);
            $table->unsignedBigInteger('click_count')->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
