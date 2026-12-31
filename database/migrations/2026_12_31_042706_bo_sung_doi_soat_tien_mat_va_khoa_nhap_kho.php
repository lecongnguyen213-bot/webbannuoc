<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('doisoatgiaohang', function (Blueprint $table) {
            $table->json('du_lieu_chot')->nullable();
        });

        Schema::create('doisoattienmat', function (Blueprint $table) {
            $table->id();

            $table->foreignId('nhan_vien_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->date('ngay_doi_soat');

            $table->unsignedInteger('so_don')->default(0);

            $table->decimal('tong_tien_thu', 15, 2)->default(0);
            $table->decimal('tong_tien_hoan', 15, 2)->default(0);
            $table->decimal('tien_phai_nop', 15, 2)->default(0);
            $table->decimal('tien_da_nop', 15, 2)->default(0);
            $table->decimal('chenh_lech', 15, 2)->default(0);

            $table->enum('trang_thai', [
                'du_tien',
                'thieu_tien',
                'thua_tien',
            ]);

            $table->foreignId('nguoi_xac_nhan_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('ngay_xac_nhan');
            $table->text('ghi_chu')->nullable();
            $table->json('du_lieu_chot')->nullable();

            $table->timestamps();

            $table->unique(
                ['nhan_vien_id', 'ngay_doi_soat'],
                'doisoattienmat_nhanvien_ngay_unique'
            );

            $table->index('ngay_doi_soat');
        });

        Schema::create('khoa_nhap_kho', function (Blueprint $table) {
            $table->unsignedTinyInteger('id')->primary();
        });

        DB::table('khoa_nhap_kho')->insert([
            'id' => 1,
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('khoa_nhap_kho');
        Schema::dropIfExists('doisoattienmat');

        Schema::table('doisoatgiaohang', function (Blueprint $table) {
            $table->dropColumn('du_lieu_chot');
        });
    }
};