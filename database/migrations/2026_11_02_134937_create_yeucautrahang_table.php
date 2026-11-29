<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('yeucautrahang', function (Blueprint $table) {
            $table->id();

            // Liên kết đơn hàng và khách hàng
            $table->foreignId('don_hang_id')
                ->constrained('donhang')
                ->restrictOnDelete();

            $table->foreignId('khach_hang_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Nội dung yêu cầu
            $table->string('ly_do', 255);
            $table->text('mo_ta');
            $table->json('minh_chung');

            // Thông tin nhận hoàn tiền
            $table->enum('phuong_thuc_hoan_tien', [
                'cod',
                'chuyen_khoan'
            ])->default('chuyen_khoan');

            $table->string('ten_ngan_hang', 100)->nullable();
            $table->string('so_tai_khoan', 50)->nullable();
            $table->string('ten_chu_tai_khoan', 150)->nullable();

            // Số tiền hoàn
            $table->decimal('so_tien_de_nghi', 15, 2);
            $table->decimal('so_tien_duoc_duyet', 15, 2)->nullable();

            // Trạng thái xử lý
            $table->enum('trang_thai', [
                'cho_duyet',
                'da_duyet',
                'tu_choi',
                'cho_nhan_hang',
                'cho_hoan_tien',
                'da_hoan_tien'
            ])->default('cho_duyet');

            // Thông tin duyệt
            $table->foreignId('nguoi_duyet_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_duyet')->nullable();
            $table->text('ly_do_tu_choi')->nullable();

            // Thông tin hoàn tiền
            $table->foreignId('nguoi_hoan_tien_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_hoan_tien')->nullable();

            $table->timestamps();

            $table->index(['don_hang_id', 'trang_thai']);
            $table->index(['khach_hang_id', 'trang_thai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yeucautrahang');
    }
};
