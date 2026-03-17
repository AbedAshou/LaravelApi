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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name' , 255);
            $table->string('phones' , 255);
            $table->string('address' , 255);
            $table->string('image' , 255);
            $table->string('nationalID' , 30);
            $table->string('notes' , 255);
            $table->tinyInteger('active')->default(1)->comment('هل الكورس مفعل او معطل');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
