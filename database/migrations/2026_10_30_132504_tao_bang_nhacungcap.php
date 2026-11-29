<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('nhacungcap', function (Blueprint $table) {
            $table->id();
            $table->string('ma_nha_cung_cap', 50)->unique();
            $table->string('ten_nha_cung_cap', 191);
            $table->string('so_dien_thoai', 20)->nullable();
            $table->string('email', 191)->nullable();
            $table->string('dia_chi', 500)->nullable();
            $table->text('ghi_chu')->nullable();
            $table->boolean('trang_thai')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('nhacungcap');
    }
};
