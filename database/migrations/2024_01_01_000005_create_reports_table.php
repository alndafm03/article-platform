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
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // المبلّغ
            $table->foreignId('article_id')->constrained()->cascadeOnDelete();
            $table->enum('reason', [
                'inappropriate_content',
                'abuse',
                'misinformation',
                'illegal_content',
                'other',
            ]);
            $table->string('status')->default('pending'); // pending | reviewed | dismissed
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
