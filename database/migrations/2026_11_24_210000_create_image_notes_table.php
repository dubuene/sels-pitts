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
            $table->string('file')->unique();   // filename inside public/images/gallery
            $table->string('comment', 400)->nullable();
            $table->boolean('ai')->default(true); // shows the "AI Generated" label
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('image_notes');
    }
};
