
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('luottruycap', function (Blueprint $table) {
            $table->id();

            $table->string('ma_phien', 64);
            $table->string('ma_khach', 64);

            $table->unsignedBigInteger('user_id')->nullable();

            $table->string('duong_dan', 500);
            $table->string('loai_trang', 30);

            $table->unsignedBigInteger('san_pham_id')->nullable();

            $table->string('thiet_bi', 20)->default('khac');

            $table->timestamp('thoi_diem')->useCurrent();

            $table->index('thoi_diem');
            $table->index(['ma_phien', 'thoi_diem']);
            $table->index(['ma_khach', 'thoi_diem']);
            $table->index(['loai_trang', 'thoi_diem']);
            $table->index(['san_pham_id', 'thoi_diem']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('luottruycap');
    }
};
