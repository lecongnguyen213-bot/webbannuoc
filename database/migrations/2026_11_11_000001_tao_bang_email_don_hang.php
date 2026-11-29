<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('email_don_hang', function (Blueprint $table) {
            $table->id();
            $table->foreignId('don_hang_id')->constrained('donhang')->cascadeOnDelete();
            $table->string('nguoi_nhan', 20); // khach hoặc admin
            $table->string('email', 191);
            $table->string('trang_thai', 20)->default('cho_gui');
            $table->unsignedInteger('so_lan_thu')->default(0);
            $table->timestamp('bat_dau_gui')->nullable();
            $table->timestamp('da_gui_luc')->nullable();
            $table->string('loi_cuoi', 500)->nullable();
            $table->timestamps();
            $table->unique(['don_hang_id', 'nguoi_nhan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('email_don_hang');
    }
};
