
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('giaohang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('don_hang_id')
                ->constrained('donhang')
                ->restrictOnDelete();

            $table->foreignId('nhan_vien_giao_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('nguoi_phan_cong_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->enum('trang_thai', [
                'cho_giao',
                'dang_giao',
                'giao_thanh_cong',
                'giao_that_bai'
            ])->default('cho_giao');

            $table->dateTime('ngay_phan_cong')->useCurrent();
            $table->dateTime('ngay_bat_dau')->nullable();
            $table->dateTime('ngay_hoan_thanh')->nullable();

            $table->string('ten_nguoi_nhan_thuc_te', 150)->nullable();
            $table->text('ghi_chu')->nullable();

            $table->timestamps();

            $table->index(['don_hang_id', 'trang_thai']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('giaohang');
    }
};
