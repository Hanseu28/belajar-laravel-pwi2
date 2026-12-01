<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('category_product', function (Blueprint $table) {
            $table->string('nama_kategori')->after('id');
            $table->text('deskripsi')->nullable()->after('nama_kategori');
        });
    }

    public function down(): void
    {
        Schema::table('category_product', function (Blueprint $table) {
            $table->dropColumn(['nama_kategori', 'deskripsi']);
        });
    }
};