<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('phieunhap', function (Blueprint $table) {
            $table->id();
            $table->string('ma_phieu_nhap', 50)->unique();

            $table->foreignId('nha_cung_cap_id')
                ->constrained('nhacungcap')
                ->restrictOnDelete();

            $table->foreignId('nguoi_tao_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('ngay_nhap')->nullable();

            $table->enum('trang_thai', [
                'nhap',
                'da_nhap',
                'huy'
            ])->default('nhap');

            $table->decimal('tong_tien', 15, 2)->default(0);
            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phieunhap');
    }
};
