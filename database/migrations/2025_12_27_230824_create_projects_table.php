<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['school', 'house', 'road', 'hospital', 'other']);
            $table->text('description');
            $table->string('location');
            $table->decimal('latitude', 10, 8)->nullable();
            $table->decimal('longitude', 11, 8)->nullable();
            $table->date('start_date');
            $table->date('expected_end_date');
            $table->integer('progress')->default(0);
            $table->enum('status', ['pending', 'active', 'completed', 'stopped'])->default('pending');
            $table->foreignId('institution_id')->constrained('users')->onDelete('cascade');
            $table->string('funder')->nullable();
            $table->string('executing_agency')->nullable();
            $table->decimal('budget', 15, 2)->nullable();
            $table->decimal('collected_amount', 15, 2)->default(0);
            $table->text('features')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->integer('views')->default(0);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('projects');
    }
};
