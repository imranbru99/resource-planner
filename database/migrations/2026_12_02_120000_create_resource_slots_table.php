<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('resource_slots', function (Blueprint $table) {
            $table->id();
            $table->string('person');
            $table->string('project');
            $table->date('week_of')->nullable();
            $table->unsignedInteger('percent')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('resource_slots');
    }
};
