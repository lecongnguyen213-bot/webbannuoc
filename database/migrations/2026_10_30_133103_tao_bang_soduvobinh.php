
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('soduvobinh', function (Blueprint $table) {
            $table->id();

            $table->foreignId('khach_hang_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('san_pham_id')
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->unsignedInteger('so_vo_dang_giu')->default(0);
            $table->decimal('so_du_tien_coc', 15, 2)->default(0);

            $table->timestamps();

            $table->unique(['khach_hang_id', 'san_pham_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('soduvobinh');
    }
};
