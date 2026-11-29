
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quanlytrangchu', function (Blueprint $table) {
            $table->id();

            // Thông tin header.
            $table->string('ten_website', 150)->default('AquaStore');
            $table->string('logo')->nullable();
            $table->string('banner_cam_ket')->nullable();
            $table->string('hotline', 30)->nullable();

            // Nhiều ảnh banner thương hiệu.
            $table->json('banner_thuong_hieu')->nullable();

            // Thông tin footer.
            $table->string('email', 150)->nullable();
            $table->text('dia_chi')->nullable();
            $table->text('gioi_thieu_footer')->nullable();
            $table->string('facebook_url', 500)->nullable();
            $table->string('zalo_url', 500)->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quanlytrangchu');
    }
};
