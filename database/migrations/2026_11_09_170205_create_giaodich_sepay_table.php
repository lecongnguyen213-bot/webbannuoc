
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giaodich_sepay', function (Blueprint $table) {
            $table->id();

            // ID giao dịch từ SePay, không được trùng
            $table->unsignedBigInteger('sepay_id')->unique();

            // Đơn hàng tương ứng, có thể chưa xác định
            $table->unsignedBigInteger('don_hang_id')
                ->nullable()
                ->index();

            $table->decimal('so_tien', 15, 2);

            $table->string('noi_dung', 2000);

            $table->string('ma_tham_chieu', 100)
                ->nullable();

            $table->enum('trang_thai', [
                'cho_doi_soat',
                'da_ghi_nhan',
                'can_kiem_tra',
            ])->default('cho_doi_soat');

            $table->string('ly_do', 500)->nullable();

            $table->timestamps();

            $table->foreign('don_hang_id')
                ->references('id')
                ->on('donhang')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('giaodich_sepay');
    }
};
