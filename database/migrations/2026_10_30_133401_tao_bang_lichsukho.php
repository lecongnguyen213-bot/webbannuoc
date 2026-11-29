
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lichsukho', function (Blueprint $table) {
            $table->id();

            $table->foreignId('san_pham_id')
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->foreignId('nguoi_thuc_hien_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('loai_bien_dong', [
                'nhap_kho',
                'xuat_ban',
                'tra_hang',
                'dieu_chinh_tang',
                'dieu_chinh_giam'
            ]);

            $table->unsignedInteger('so_luong');

            $table->unsignedInteger('ton_truoc');
            $table->unsignedInteger('ton_sau');

            $table->foreignId('phieu_nhap_id')
                ->nullable()
                ->constrained('phieunhap')
                ->restrictOnDelete();

            $table->foreignId('don_hang_id')
                ->nullable()
                ->constrained('donhang')
                ->restrictOnDelete();

            $table->string('ma_tham_chieu', 100)->nullable();

            $table->text('ghi_chu')->nullable();

            $table->timestamps();

            $table->index(['san_pham_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lichsukho');
    }
};
