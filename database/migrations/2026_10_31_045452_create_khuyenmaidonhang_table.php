
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('khuyenmaidonhang', function (Blueprint $table) {
            $table->id();

            // Đơn hàng được áp dụng khuyến mãi
            $table->foreignId('don_hang_id')
                ->unique()
                ->constrained('donhang')
                ->restrictOnDelete();

            // Chương trình khuyến mãi
            $table->foreignId('khuyen_mai_id')
                ->constrained('khuyenmai')
                ->restrictOnDelete();

            // Lưu thông tin tại thời điểm đặt hàng
            $table->string('ten_khuyen_mai', 200);

            $table->enum('loai_khuyen_mai', [
                'tang_san_pham',
                'tang_phu_kien',
                'giam_phan_tram',
                'mien_phi_ship',
            ]);

            // Thông số khuyến mãi tại thời điểm áp dụng
            $table->unsignedInteger('so_luong_mua')->nullable();
            $table->unsignedInteger('so_luong_tang')->nullable();

            $table->decimal('phan_tram_giam', 5, 2)->nullable();

            // Số tiền được giảm
            $table->decimal('so_tien_giam', 15, 2)->default(0);

            // Số tiền phí giao hàng được miễn
            $table->decimal('phi_giao_hang_giam', 15, 2)->default(0);

            // Quà tặng đã áp dụng
            $table->foreignId('san_pham_tang_id')
                ->nullable()
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->unsignedInteger('so_luong_qua_tang')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khuyenmaidonhang');
    }
};
//php artisan make:migration create_khuyenmaidonhang_table