<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('service_categories');
            $table->foreignId('department_id')->constrained('departments');
            $table->string('name');
            $table->text('description')->nullable();
            $table->json('requirements')->nullable();
            $table->integer('processing_time_days')->default(7);
            $table->decimal('fee', 8, 2)->default(0);
            $table->boolean('is_online')->default(true);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('services');
    }
};