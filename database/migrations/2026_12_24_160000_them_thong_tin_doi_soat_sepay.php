<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('donhang', function (Blueprint $table) {

            // Tong tien yeu cau ban dau qua SePay.
            $table->decimal('sepay_tong_yeu_cau', 15, 2)
                ->nullable();

        });

        Schema::table('giaodich_sepay', function (Blueprint $table) {

            // So tien duoc ap dung vao yeu cau thanh toan.
            $table->decimal('so_tien_ap_dung', 15, 2)
                ->default(0);

            // So tien can admin doi soat thu cong.
            $table->decimal('so_tien_doi_soat', 15, 2)
                ->default(0);

            // Ket qua doi soat: dung hoac khong_dung.
            $table->string('ket_qua_doi_soat', 30)
                ->nullable();

            $table->string('ghi_chu_doi_soat', 500)
                ->nullable();

            $table->unsignedBigInteger('nguoi_doi_soat_id')
                ->nullable();

            $table->dateTime('ngay_doi_soat')
                ->nullable();

        });
    }

    public function down(): void
    {
        Schema::table('giaodich_sepay', function (Blueprint $table) {

            $table->dropColumn([
                'so_tien_ap_dung',
                'so_tien_doi_soat',
                'ket_qua_doi_soat',
                'ghi_chu_doi_soat',
                'nguoi_doi_soat_id',
                'ngay_doi_soat',
            ]);

        });

        Schema::table('donhang', function (Blueprint $table) {
            $table->dropColumn('sepay_tong_yeu_cau');
        });
    }
};