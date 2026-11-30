<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('class_profiles', function (Blueprint $table) {
            $table->id();
            $table->string('class_name');
            $table->string('academic_year');
            $table->string('homeroom_teacher')->nullable();
            $table->string('motto')->nullable();
            $table->text('description')->nullable();
            $table->string('logo_path')->nullable();
            $table->string('banner_path')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('class_profiles');
    }
};
