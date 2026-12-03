<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tbl_data_pribadi', function (Blueprint $table) {
            $table->id();
            $table->string('nama', 100);
            $table->text('headline');
            $table->text('deskripsi');
            $table->string('foto', 255);
            $table->string('github_url', 255);
            $table->string('linkedin_url', 255);
            $table->string('status_ketersediaan', 150);
            $table->timestamp('created_at')->useCurrent();
        });

        Schema::create('tbl_pendidikan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_id')->constrained('tbl_data_pribadi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('jenjang', 100);
            $table->string('institusi', 150);
            $table->string('periode', 100);
            $table->string('status', 100);
            $table->text('deskripsi');
            $table->integer('urutan')->default(1);
        });

        Schema::create('tbl_pengalaman', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_id')->constrained('tbl_data_pribadi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('jabatan', 150);
            $table->string('institusi', 150);
            $table->string('tahun', 50);
            $table->text('deskripsi');
            $table->integer('urutan')->default(1);
        });

        Schema::create('tbl_portofolio', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_id')->constrained('tbl_data_pribadi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('judul', 150);
            $table->string('tahun', 20);
            $table->string('kategori', 100);
            $table->text('deskripsi');
            $table->string('link_demo', 255)->nullable();
            $table->string('link_github', 255)->nullable();
            $table->string('link_detail', 255)->nullable();
            $table->integer('urutan')->default(1);
        });

        Schema::create('tbl_skill', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_id')->constrained('tbl_data_pribadi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('kategori', 100);
            $table->text('nama_skill');
            $table->integer('urutan')->default(1);
        });

        Schema::create('tbl_kontak', function (Blueprint $table) {
            $table->id();
            $table->foreignId('profil_id')->constrained('tbl_data_pribadi')->cascadeOnDelete()->cascadeOnUpdate();
            $table->string('jenis_kontak', 50);
            $table->string('label', 100);
            $table->string('nilai', 255);
            $table->string('url', 255)->nullable();
            $table->integer('urutan')->default(1);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tbl_kontak');
        Schema::dropIfExists('tbl_skill');
        Schema::dropIfExists('tbl_portofolio');
        Schema::dropIfExists('tbl_pengalaman');
        Schema::dropIfExists('tbl_pendidikan');
        Schema::dropIfExists('tbl_data_pribadi');
    }
};
