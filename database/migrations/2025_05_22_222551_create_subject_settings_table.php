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
        Schema::create('subject_settings', function (Blueprint $table) {
            $table->id();
            $table->string('image');
            $table->string('start');
            $table->string('end');
            $table->string('code');  
            $table->string('published');  
            $table->integer('sid');               
            $table->timestamps();
            $table->SoftDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subject_settings');
    }
};
