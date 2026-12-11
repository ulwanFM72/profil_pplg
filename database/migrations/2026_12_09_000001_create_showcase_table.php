<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('showcase', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori');
            $table->text('deskripsi')->nullable();
            $table->string('foto')->nullable();
            $table->string('url_demo')->nullable();
            $table->string('url_repo')->nullable();
            $table->json('teknologi')->nullable();
            $table->string('pembuat')->nullable();
            $table->unsignedSmallInteger('tahun');
            $table->boolean('unggulan')->default(false);   // tampil di carousel
            $table->unsignedInteger('urutan')->default(0);
            $table->enum('status', ['tampil', 'draft'])->default('tampil');
            $table->softDeletes();
            $table->timestamps();

            $table->index(['status', 'unggulan', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('showcase');
    }
};
