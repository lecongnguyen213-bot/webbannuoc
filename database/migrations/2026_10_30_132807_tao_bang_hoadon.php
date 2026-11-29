
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('hoadon', function (Blueprint $table) {
            $table->id();

            $table->string('ma_hoa_don', 50)->unique();

            $table->foreignId('don_hang_id')
                ->unique()
                ->constrained('donhang')
                ->restrictOnDelete();

            $table->foreignId('nguoi_lap_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('ngay_lap')->useCurrent();

            $table->decimal('tong_tien_hang', 15, 2);
            $table->decimal('phi_giao_hang', 15, 2)->default(0);
            $table->decimal('tong_thanh_toan', 15, 2);

            $table->string('anh_hoa_don', 500)->nullable();

            $table->dateTime('ngay_tai_anh')->nullable();

            $table->foreignId('nguoi_tai_anh_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('ghi_chu')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('hoadon');
    }
};
