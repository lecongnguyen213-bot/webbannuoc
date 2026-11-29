<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('thanhtoan', function (Blueprint $table) {
            $table->id();

            $table->string('ma_giao_dich', 50)->unique();

            $table->foreignId('don_hang_id')
                ->constrained('donhang')
                ->restrictOnDelete();

            $table->enum('loai_giao_dich', [
                'thanh_toan',
                'hoan_tien'
            ])->default('thanh_toan');

            $table->enum('phuong_thuc', [
                'cod',
                'chuyen_khoan'
            ]);

            $table->decimal('so_tien', 15, 2);

            $table->enum('trang_thai', [
                'cho_xu_ly',
                'thanh_cong',
                'that_bai',
                'da_huy'
            ])->default('cho_xu_ly');

            $table->string('ma_tham_chieu', 100)->nullable();

            $table->foreignId('nguoi_xac_nhan_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_thanh_toan')->nullable();

            $table->text('ghi_chu')->nullable();

            $table->timestamps();

            $table->index(['don_hang_id', 'trang_thai']);
            $table->index('ma_tham_chieu');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('thanhtoan');
    }
};  