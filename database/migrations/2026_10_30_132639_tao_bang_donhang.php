
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('donhang', function (Blueprint $table) {
            $table->id();

            $table->string('ma_don_hang', 50)->unique();

            $table->foreignId('khach_hang_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('ten_nguoi_nhan', 150);
            $table->string('so_dien_thoai_nhan', 20);
            $table->string('dia_chi_giao', 500);

            $table->dateTime('ngay_dat')->useCurrent();

            $table->enum('trang_thai', [
                'cho_xac_nhan',
                'da_xac_nhan',
                'dang_chuan_bi',
                'dang_giao',
                'da_giao',
                'da_huy'
            ])->default('cho_xac_nhan');

            $table->enum('phuong_thuc_thanh_toan', [
                'cod',
                'chuyen_khoan'
            ])->default('cod');

            $table->enum('trang_thai_thanh_toan', [
                'chua_thanh_toan',
                'da_thanh_toan',
                'hoan_tien'
            ])->default('chua_thanh_toan');

            $table->decimal('tong_tien_hang', 15, 2)->default(0);
            $table->decimal('phi_giao_hang', 15, 2)->default(0);
            $table->decimal('tong_tien', 15, 2)->default(0);

            $table->text('ghi_chu')->nullable();

            $table->foreignId('nhan_vien_xac_nhan_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_xac_nhan')->nullable();
            $table->dateTime('ngay_giao_thanh_cong')->nullable();

            $table->timestamps();

            $table->index(['khach_hang_id', 'trang_thai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('donhang');
    }
};
