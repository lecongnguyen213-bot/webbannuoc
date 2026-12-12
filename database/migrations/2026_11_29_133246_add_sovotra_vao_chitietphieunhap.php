<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chitietphieunhap', function (Blueprint $table) {
            if (!Schema::hasColumn('chitietphieunhap', 'so_vo_tra')) {
                $table->unsignedInteger('so_vo_tra')->default(0)->after('so_luong');
            }
        });
    }

    public function down(): void
    {
        Schema::table('chitietphieunhap', function (Blueprint $table) {
            if (Schema::hasColumn('chitietphieunhap', 'so_vo_tra')) {
                $table->dropColumn('so_vo_tra');
            }
        });
    }
};