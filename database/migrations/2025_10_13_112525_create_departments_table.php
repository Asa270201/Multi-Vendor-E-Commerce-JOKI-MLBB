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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('meta_title')->nullable();         // SEO title
            $table->text('meta_description')->nullable();      // SEO description
            $table->string('meta_keywords')->nullable();       // SEO keywords
            $table->boolean('active')->default(true);          // Status aktif/tidak
            $table->timestamps();                              // created_at & updated_at
            $table->softDeletes();                             // deleted_at (optional)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('departments');
    }
};
