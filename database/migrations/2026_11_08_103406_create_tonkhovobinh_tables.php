
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tonkhovobinh', function (Blueprint $table) {
            $table->id();
            $table->string('thuong_hieu', 100)->unique();
            $table->unsignedInteger('so_vo_rong')->default(0);
            $table->boolean('da_kiem_ke')->default(false);
            $table->timestamps();
        });

        Schema::create('lichsutonvobinh', function (Blueprint $table) {
            $table->id();

            $table->foreignId('ton_kho_vo_binh_id')
                ->constrained('tonkhovobinh')
                ->restrictOnDelete();

            $table->enum('loai_bien_dong', [
                'kiem_ke_dau_ky',
                'thu_hoi_khach',
                'xuat_nha_cung_cap',
                'nhap_nha_cung_cap',
                'dieu_chinh_tang',
                'dieu_chinh_giam',
            ]);

            $table->unsignedInteger('so_luong');
            $table->unsignedInteger('ton_truoc');
            $table->unsignedInteger('ton_sau');

            $table->string('ma_tham_chieu', 100)->nullable();
            $table->string('ma_nguon', 191)->unique();

            $table->foreignId('nguoi_thuc_hien_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->text('ghi_chu')->nullable();
            $table->timestamps();

            $table->index(['ton_kho_vo_binh_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lichsutonvobinh');
        Schema::dropIfExists('tonkhovobinh');
    }
};
