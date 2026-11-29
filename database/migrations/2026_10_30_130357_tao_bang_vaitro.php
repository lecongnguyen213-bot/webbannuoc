
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaitro', function (Blueprint $table) {
            $table->id();
            $table->string('ma_vai_tro', 30)->unique();
            $table->string('ten_vai_tro', 100);
            $table->string('mo_ta')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaitro');
    }
};
