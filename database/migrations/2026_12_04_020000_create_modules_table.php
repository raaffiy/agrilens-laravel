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
        Schema::create('modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('image')->nullable();
            $table->string('document')->nullable();
            $table->string('title');
            $table->string('category', 100);
            $table->text('short_desc')->nullable();
            $table->text('long_desc')->nullable();
            $table->text('benefits')->nullable();
            $table->text('planting_steps')->nullable();
            $table->text('care_tips')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('modules');
    }
};

