<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->string('section', 32)->nullable()->index();
            $table->string('cover', 32)->nullable();
            $table->string('intro', 500)->nullable();
            $table->timestamp('featured_at')->nullable()->index();
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropIndex(['section']);
            $table->dropIndex(['featured_at']);
            $table->dropColumn(['section','cover','intro','featured_at']);
        });
    }
};
