<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('khu_vuc_giao_hang', function (Blueprint $table) {
            $table->id();
            $table->string('ma_khu_vuc', 30)->unique();
            $table->string('ten_phuong_xa', 150);
            $table->string('ten_tinh_thanh', 150);
            $table->unsignedBigInteger('phi_giao_hang')->default(0);
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
            $table->index(['trang_thai', 'ten_tinh_thanh', 'ten_phuong_xa'], 'khu_vuc_hoat_dong_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khu_vuc_giao_hang');
    }
};
