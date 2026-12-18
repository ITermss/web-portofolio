<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->string('name')->default('Uncategorized');
        });
        Schema::table('skills', function (Blueprint $table) {
            $table->string('name')->default('Skill');
            $table->unsignedTinyInteger('level')->default(1);
        });
        Schema::table('technologies', function (Blueprint $table) {
            $table->string('name')->default('Technology');
        });
        Schema::table('projects', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
        });
        Schema::table('project_images', function (Blueprint $table) {
            $table->string('caption')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
        });
        Schema::table('users', function (Blueprint $table) {
            $table->string('profile_photo')->nullable();
        });
        Schema::create('project_skill', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->foreignId('skill_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['project_id', 'skill_id']);
        });

        // Isi slug untuk data project lama agar URL detail dapat memakai slug.
        foreach (DB::table('projects')->orderBy('id')->get() as $project) {
            $base = Str::slug($project->judul) ?: 'project';
            $slug = $base; $suffix = 1;
            while (DB::table('projects')->where('slug', $slug)->where('id', '!=', $project->id)->exists()) {
                $slug = $base.'-'.$suffix++;
            }
            DB::table('projects')->where('id', $project->id)->update(['slug' => $slug]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('project_skill');
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('profile_photo'));
        Schema::table('project_images', fn (Blueprint $table) => $table->dropColumn(['caption','sort_order']));
        Schema::table('projects', function (Blueprint $table) {
            $table->dropForeign(['category_id']);
            $table->dropUnique(['slug']);
            $table->dropColumn(['category_id','slug']);
        });
        Schema::table('technologies', fn (Blueprint $table) => $table->dropColumn('name'));
        Schema::table('skills', fn (Blueprint $table) => $table->dropColumn(['name','level']));
        Schema::table('categories', fn (Blueprint $table) => $table->dropColumn('name'));
    }
};
