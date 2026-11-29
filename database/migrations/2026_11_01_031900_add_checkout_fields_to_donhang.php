<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('donhang', function (Blueprint $table) {
            $table->foreignId('khu_vuc_giao_hang_id')
                ->nullable()
                ->constrained('khu_vuc_giao_hang')
                ->restrictOnDelete();

            $table->string('ten_khu_vuc_giao', 350)->nullable();
            $table->decimal('tien_coc_vo_du_kien', 15, 2)->default(0);
            $table->decimal('so_tien_giam', 15, 2)->default(0);
            $table->json('vo_doi_du_kien')->nullable();
        });

        Schema::table('chitietdonhang', function (Blueprint $table) {
            $table->boolean('la_qua_tang')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('chitietdonhang', function (Blueprint $table) {
            $table->dropColumn('la_qua_tang');
        });

        Schema::table('donhang', function (Blueprint $table) {
            $table->dropConstrainedForeignId('khu_vuc_giao_hang_id');
            $table->dropColumn([
                'ten_khu_vuc_giao',
                'tien_coc_vo_du_kien',
                'so_tien_giam',
                'vo_doi_du_kien',   
            ]);
        });
    }
};