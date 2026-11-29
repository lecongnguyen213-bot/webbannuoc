
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giaodichvobinh', function (Blueprint $table) {
            $table->id();

            $table->foreignId('khach_hang_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('san_pham_id')
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->foreignId('don_hang_id')
                ->nullable()
                ->constrained('donhang')
                ->restrictOnDelete();

            $table->foreignId('giao_hang_id')
                ->nullable()
                ->constrained('giaohang')
                ->restrictOnDelete();

            $table->enum('loai_giao_dich', [
                'giao_vo',
                'thu_hoi_vo',
                'dieu_chinh_tang',
                'dieu_chinh_giam'
            ]);

            $table->unsignedInteger('so_luong');

            $table->enum('trang_thai', [
                'cho_xac_nhan',
                'da_xac_nhan',
                'da_huy'
            ])->default('cho_xac_nhan');

            $table->foreignId('nguoi_xac_nhan_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_xac_nhan')->nullable();
            $table->text('ghi_chu')->nullable();

            $table->timestamps();

            $table->index(['khach_hang_id', 'san_pham_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('giaodichvobinh');
    }
};
