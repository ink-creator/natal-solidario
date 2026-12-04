<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('goals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_id')->nullable()->constrained('goals')->cascadeOnDelete();
            $table->string('name')->unique();
            $table->string('unit', 50);
            $table->decimal('target_quantity', 12, 3);
            $table->decimal('minimum_quantity', 12, 3)->nullable();
            $table->decimal('maximum_quantity', 12, 3)->nullable();
            $table->timestamps();
        });

        Schema::create('class_goal_contributions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('class_access_id')->constrained('class_accesses')->cascadeOnDelete();
            $table->foreignId('goal_id')->constrained()->cascadeOnDelete();
            $table->decimal('quantity', 12, 3)->default(0);
            $table->timestamps();
            $table->unique(['class_access_id', 'goal_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_goal_contributions');
        Schema::dropIfExists('goals');
    }
};
