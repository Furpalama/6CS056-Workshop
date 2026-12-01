<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->renameColumn('course_name', 'name');

            $table->string('course_code')->nullable()->change();

            $table->decimal('fee', 10, 2)->default(0);
            $table->string('difficulty')->default('Easy');
            $table->boolean('is_active')->default(true);
        });
    }

    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn(['fee', 'difficulty', 'is_active']);
            $table->renameColumn('name', 'course_name');
        });
    }
};