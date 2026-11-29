
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('yeucautravo', function (Blueprint $table) {
            $table->id();

            $table->string('ma_yeu_cau', 50)->unique();

            $table->foreignId('khach_hang_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('ten_nguoi_lien_he', 150);
            $table->string('so_dien_thoai', 20);
            $table->string('dia_chi_thu_hoi', 500);

            $table->enum('trang_thai', [
                'cho_xac_nhan',
                'da_xac_nhan',
                'dang_thu_hoi',
                'da_kiem_tra',
                'hoan_thanh',
                'da_huy'
            ])->default('cho_xac_nhan');

            $table->foreignId('nhan_vien_thu_hoi_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_yeu_cau')->useCurrent();
            $table->dateTime('ngay_thu_hoi')->nullable();
            $table->dateTime('ngay_hoan_thanh')->nullable();

            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['khach_hang_id', 'trang_thai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('yeucautravo');
    }
};
