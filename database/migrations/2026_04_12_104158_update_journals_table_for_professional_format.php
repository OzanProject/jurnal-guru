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
        Schema::table('journals', function (Blueprint $table) {
            $table->string('theme')->nullable()->after('date');
            $table->string('sub_theme')->nullable()->after('theme');
            $table->integer('meeting_number')->nullable()->after('sub_theme');
            $table->text('main_material')->nullable()->after('meeting_number');
            $table->text('learning_activity')->nullable()->after('main_material');
            $table->text('learning_assessment')->nullable()->after('learning_activity');
            $table->integer('student_sick')->default(0)->after('learning_assessment');
            $table->integer('student_permit')->default(0)->after('student_sick');
            $table->integer('student_alpha')->default(0)->after('student_permit');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->dropColumn([
                'theme', 'sub_theme', 'meeting_number', 'main_material', 
                'learning_activity', 'learning_assessment', 
                'student_sick', 'student_permit', 'student_alpha'
            ]);
        });
    }
};
