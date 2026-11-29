
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chitietphieunhap', function (Blueprint $table) {
            $table->id();

            $table->foreignId('phieu_nhap_id')
                ->constrained('phieunhap')
                ->cascadeOnDelete();

            $table->foreignId('san_pham_id')
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->unsignedInteger('so_luong');
            $table->decimal('don_gia_nhap', 15, 2);
            $table->decimal('thanh_tien', 15, 2);

            $table->unique(['phieu_nhap_id', 'san_pham_id']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chitietphieunhap');
    }
};
