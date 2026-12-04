<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('image_notes', function (Blueprint $table) {
            $table->id();
            $table->string('image_url');
            $table->text('note');
            $table->decimal('x', 8, 2);
            $table->decimal('y', 8, 2);
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('image_notes');
    }
};
