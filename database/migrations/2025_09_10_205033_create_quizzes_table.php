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
        Schema::create('quizzes', function (Blueprint $table) {
            $table->id();
            $table->integer('subjectid');
            $table->string('name');
            $table->string('content')->nullable();
            $table->boolean('suffleanswers');
            $table->integer('timelimit')->nullable();
            $table->integer('attempts')->nullable();
            $table->boolean('seequizresponse');
            $table->boolean('showonequestionatatime');
            $table->string('available')->nullable();
            $table->string('until')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quizzes');
    }
};
