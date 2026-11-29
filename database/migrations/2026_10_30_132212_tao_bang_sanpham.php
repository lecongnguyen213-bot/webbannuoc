
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanpham', function (Blueprint $table) {
            $table->id();

            $table->foreignId('danh_muc_id')
                ->constrained('danhmuc')
                ->restrictOnDelete();

            $table->string('ma_san_pham', 50)->unique();
            $table->string('ten_san_pham', 200);

            $table->string('thuong_hieu', 100)->nullable();
            $table->string('dung_tich', 50)->nullable();
            $table->string('don_vi_tinh', 50);

            $table->unsignedInteger('so_luong_dong_goi')->default(1);

            $table->decimal('gia_ban', 15, 2);
            $table->text('mo_ta')->nullable();

            $table->string('hinh_anh', 500)->nullable();

            $table->boolean('co_vo_binh')->default(false);
            $table->decimal('tien_coc_vo', 15, 2)->default(0);

            $table->boolean('trang_thai')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanpham');
    }
};
