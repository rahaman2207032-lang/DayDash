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
        Schema::dropIfExists('categories');

        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('categoryname');
            $table->string('name');
            $table->foreignId('task_id')->nullable()->constrained('tasks')->nullOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');

        Schema::create('categories', function (Blueprint $table): void {
            $table->id();
            $table->string('categoryname');
            $table->foreignId('task_id')->constrained('tasks')->onDelete('cascade')->nullable();
            $table->timestamps();
        });
    }
};
