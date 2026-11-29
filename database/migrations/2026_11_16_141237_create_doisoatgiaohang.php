
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('doisoatgiaohang', function (Blueprint $table) {
            $table->id();

            // 1. Moi nhan vien chi co mot ban doi soat moi ngay.
            $table->unsignedBigInteger('nhan_vien_giao_id');
            $table->date('ngay_doi_soat');

            // 2. Luu so lieu tai thoi diem xac nhan.
            $table->unsignedInteger('so_don_thanh_cong')->default(0);
            $table->unsignedInteger('so_don_that_bai')->default(0);

            $table->decimal('tong_tien_thu', 15, 2)->default(0);
            $table->decimal('tong_tien_hoan', 15, 2)->default(0);
            $table->decimal('tien_phai_nop', 15, 2)->default(0);
            $table->decimal('tien_da_nop', 15, 2)->default(0);
            $table->decimal('chenh_lech', 15, 2)->default(0);

            // 3. Thong tin xac nhan cua Admin.
            $table->enum('trang_thai', [
                'du_tien',
                'thieu_tien',
                'thua_tien',
            ]);

            $table->unsignedBigInteger('nguoi_xac_nhan_id');
            $table->dateTime('ngay_xac_nhan');
            $table->text('ghi_chu')->nullable();

            $table->timestamps();

            // 4. Ngan doi soat trung mot nhan vien trong mot ngay.
            $table->unique(
                ['nhan_vien_giao_id', 'ngay_doi_soat'],
                'doisoatgiaohang_nhanvien_ngay_unique'
            );

            $table->index('ngay_doi_soat');

            $table->foreign('nhan_vien_giao_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();

            $table->foreign('nguoi_xac_nhan_id')
                ->references('id')
                ->on('users')
                ->restrictOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doisoatgiaohang');
    }
};
