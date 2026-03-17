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
        Schema::create('training_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('CourseID')->references('id')->on('courses')->onUpdate('cascade');
            $table->date('start_date')->comment('تاريخ بداية الدورة ');
            $table->date('end_date')->comment('تاريخ نهاية الدورة ');
            $table->decimal('price' ,10,2);
             $table->string('notes' , 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('training_courses');
    }
};
