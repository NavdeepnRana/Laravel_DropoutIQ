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
            $table->string('name');
            $table->unsignedTinyInteger('age');
            $table->enum('gender', ['male', 'female', 'other']);
            $table->enum('caste', ['SC', 'ST', 'OBC', 'General']);
            $table->unsignedTinyInteger('class');
            $table->string('section', 5);
            $table->foreignId('school_id')->constrained('schools')->cascadeOnDelete();
            $table->date('enrollment_date');
            $table->decimal('family_income', 12, 2)->nullable();
            $table->string('parent_education')->nullable();
            $table->string('parent_occupation')->nullable();
            $table->decimal('marks_percentage', 5, 2)->default(0);
            $table->decimal('attendance_percentage', 5, 2)->default(0);
            $table->enum('status', ['active', 'dropout', 'transferred'])->default('active');
            $table->date('dropout_date')->nullable();
            $table->string('dropout_reason')->nullable();
            $table->enum('risk_level', ['low', 'medium', 'high'])->default('low');
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();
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
