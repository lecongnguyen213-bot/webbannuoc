
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('khuyenmai', function (Blueprint $table) {
            $table->id();

            // Thông tin chương trình
            $table->string('ma_khuyen_mai', 50)->unique();
            $table->string('tieu_de', 200);
            $table->text('noi_dung')->nullable();
            $table->string('hinh_anh')->nullable();

            // Bốn loại khuyến mãi
            $table->enum('loai_khuyen_mai', [
                'tang_san_pham',
                'tang_phu_kien',
                'giam_phan_tram',
                'mien_phi_ship',
            ]);

            // Phạm vi áp dụng
            $table->enum('pham_vi', [
                'toan_bo',
                'danh_muc',
                'san_pham',
            ])->default('toan_bo');

            $table->foreignId('danh_muc_id')
                ->nullable()
                ->constrained('danhmuc')
                ->restrictOnDelete();

            $table->foreignId('san_pham_id')
                ->nullable()
                ->constrained('sanpham')
                ->restrictOnDelete();

            // Điều kiện và quyền lợi
            $table->unsignedInteger('so_luong_mua')->nullable();
            $table->unsignedInteger('so_luong_tang')->nullable();
            $table->decimal('phan_tram_giam', 5, 2)->nullable();

            // Sản phẩm hoặc phụ kiện được tặng
            $table->foreignId('san_pham_tang_id')
                ->nullable()
                ->constrained('sanpham')
                ->restrictOnDelete();

            // Thời gian và trạng thái
            $table->dateTime('ngay_bat_dau');
            $table->dateTime('ngay_ket_thuc');
            $table->boolean('trang_thai')->default(false);

            $table->timestamps();

            $table->index([
                'trang_thai',
                'ngay_bat_dau',
                'ngay_ket_thuc',
            ], 'idx_khuyenmai_hieuluc');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('khuyenmai');
    }
};
