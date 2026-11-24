<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('educations')) {
            Schema::create('educations', function (Blueprint $table) {
                $table->id();
                $table->string('institution');
                $table->string('degree');
                $table->string('faculty')->nullable();
                $table->string('location')->nullable();
                $table->string('period')->nullable();
                $table->string('status_text')->nullable();
                $table->string('badge_code', 20)->default('UGM');
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            DB::table('educations')->insert([
                'institution' => 'Universitas Gadjah Mada',
                'degree'      => 'D4 Teknologi Rekayasa Perangkat Lunak',
                'faculty'     => 'Sekolah Vokasi',
                'location'    => 'Yogyakarta',
                'period'      => 'Angkatan 2025',
                'status_text' => 'Sedang menempuh pendidikan',
                'badge_code'  => 'UGM',
                'sort_order'  => 1,
                'created_at'  => now(),
                'updated_at'  => now(),
            ]);
        }

        if (! Schema::hasTable('experiences')) {
            Schema::create('experiences', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->string('type')->default('PROJECT AKADEMIK');
                $table->string('role')->default('WEB DEVELOPMENT');
                $table->text('description');
                $table->string('tags')->nullable();
                $table->unsignedInteger('sort_order')->default(0);
                $table->timestamps();
            });

            DB::table('experiences')->insert([
                [
                    'title'       => 'Web Portfolio',
                    'type'        => 'PROJECT AKADEMIK',
                    'role'        => 'WEB DEVELOPMENT',
                    'description' => 'Mengembangkan website portfolio menggunakan Laravel. Implementasi mencakup autentikasi, pengelolaan project, dashboard, upload thumbnail, dan gallery.',
                    'tags'        => 'Laravel,PHP,MySQL',
                    'sort_order'  => 1,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
                [
                    'title'       => 'RacketRent',
                    'type'        => 'PROJECT AKADEMIK',
                    'role'        => 'WEB APPLICATION',
                    'description' => 'Membangun website penyewaan perlengkapan olahraga raket dengan fitur CRUD dan pengelolaan data produk.',
                    'tags'        => 'PHP,CSS,JavaScript',
                    'sort_order'  => 2,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
                [
                    'title'       => 'Sistem Inventaris Laboratorium',
                    'type'        => 'ONGOING PROJECT',
                    'role'        => 'BACKEND DEVELOPMENT',
                    'description' => 'Mengembangkan aplikasi inventaris laboratorium sekolah dengan fokus pada layanan backend, pengelolaan database, autentikasi, dan pengaturan hak akses pengguna.',
                    'tags'        => 'Laravel,REST API,Database',
                    'sort_order'  => 3,
                    'created_at'  => now(),
                    'updated_at'  => now(),
                ],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('experiences');
        Schema::dropIfExists('educations');
    }
};
