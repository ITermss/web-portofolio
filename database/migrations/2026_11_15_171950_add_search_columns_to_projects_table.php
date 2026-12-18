<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            if (!Schema::hasColumn('projects', 'short_description')) {
                $table->string('short_description')->nullable();
            }

            if (!Schema::hasColumn('projects', 'project_date')) {
                $table->date('project_date')->nullable();
            }

            if (!Schema::hasColumn('projects', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }

            if (!Schema::hasColumn('projects', 'project_url')) {
                $table->string('project_url')->nullable();
            }

            if (!Schema::hasColumn('projects', 'repository_url')) {
                $table->string('repository_url')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $columns = [
                'short_description',
                'project_date',
                'is_featured',
                'project_url',
                'repository_url',
            ];

            foreach ($columns as $column) {
                if (Schema::hasColumn('projects', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};