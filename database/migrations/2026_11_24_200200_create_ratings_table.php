<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('site_key');
            $table->unsignedTinyInteger('score');
            $table->timestamps();

            $table->unique(['user_id', 'site_key']);
            $table->index('site_key');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ratings');
    }
};
