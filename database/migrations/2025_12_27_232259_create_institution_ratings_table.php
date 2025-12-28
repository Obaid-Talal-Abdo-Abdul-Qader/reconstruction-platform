<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('institution_ratings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('institution_id')->constrained('users')->onDelete('cascade');
            $table->integer('rating')->default(5);
            $table->text('comment')->nullable();
            $table->enum('aspect', ['transparency', 'efficiency', 'communication', 'overall']);
            $table->boolean('is_approved')->default(true);
            $table->timestamps();

            $table->unique(['user_id', 'institution_id', 'aspect']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('institution_ratings');
    }
};
