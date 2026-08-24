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
            $table->text('learning_objectives')->nullable()->after('main_material');
            $table->string('teaching_methods')->nullable()->after('learning_objectives');
            $table->string('teaching_models')->nullable()->after('teaching_methods');
            $table->string('deep_learning_approach')->nullable()->after('teaching_models');
            $table->text('learning_reflection')->nullable()->after('deep_learning_approach');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('journals', function (Blueprint $table) {
            $table->dropColumn([
                'learning_objectives',
                'teaching_methods',
                'teaching_models',
                'deep_learning_approach',
                'learning_reflection'
            ]);
        });
    }
};
