
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('khu_vuc_giao_hang', function (Blueprint $table) {
            $table->unsignedBigInteger('nhanviengiaomacdinhid')->nullable();
            $table->index('nhanviengiaomacdinhid', 'kv_nvgiao_idx');
        });
    }

    public function down(): void
    {
        Schema::table('khu_vuc_giao_hang', function (Blueprint $table) {
            $table->dropIndex('kv_nvgiao_idx');
            $table->dropColumn('nhanviengiaomacdinhid');
        });
    }
};
