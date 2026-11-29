
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chitietyeucautravo', function (Blueprint $table) {
            $table->id();

            $table->foreignId('yeu_cau_tra_vo_id')
                ->constrained('yeucautravo')
                ->cascadeOnDelete();

            $table->foreignId('san_pham_id')
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->unsignedInteger('so_luong_yeu_cau');

            $table->unsignedInteger('so_luong_thuc_nhan')
                ->default(0);

            $table->unsignedInteger('so_luong_dat')
                ->default(0);

            $table->unsignedInteger('so_luong_khong_dat')
                ->default(0);

            $table->decimal('tien_coc_moi_vo', 15, 2)
                ->default(0);

            $table->decimal('tien_hoan_du_kien', 15, 2)
                ->default(0);

            $table->decimal('tien_hoan_thuc_te', 15, 2)
                ->default(0);

            $table->text('ghi_chu_kiem_tra')->nullable();

            $table->timestamps();

            $table->unique([
                'yeu_cau_tra_vo_id',
                'san_pham_id'
            ]);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chitietyeucautravo');
    }
};
