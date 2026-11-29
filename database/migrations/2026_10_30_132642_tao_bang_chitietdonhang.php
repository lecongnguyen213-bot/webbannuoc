
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chitietdonhang', function (Blueprint $table) {
            $table->id();

            $table->foreignId('don_hang_id')
                ->constrained('donhang')
                ->cascadeOnDelete();

            $table->foreignId('san_pham_id')
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->string('ten_san_pham', 200);
            $table->string('don_vi_tinh', 50);

            $table->unsignedInteger('so_luong');
            $table->decimal('don_gia', 15, 2);
            $table->decimal('thanh_tien', 15, 2);

            $table->timestamps();

            $table->index('don_hang_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chitietdonhang');
    }
};
