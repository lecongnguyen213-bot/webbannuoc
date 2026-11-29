
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tonkho', function (Blueprint $table) {
            $table->id();

            $table->foreignId('san_pham_id')
                ->unique()
                ->constrained('sanpham')
                ->restrictOnDelete();

            $table->unsignedInteger('so_luong_ton')->default(0);
            $table->unsignedInteger('so_luong_giu')->default(0);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tonkho');
    }
};
