<?php

use App\Services\ThanhToan\HetHanThanhToanService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {

    $this->comment(Inspiring::quote());

})->purpose('Display an inspiring quote');

// Gui email xac nhan don hang.
Schedule::command('aquastore:gui-email-don-hang')
    ->everyMinute()
    ->withoutOverlapping();

// Lenh xu ly don SePay het han.
Artisan::command(
    'aquastore:xu-ly-don-sepay-het-han',
    function () {

        $soLuong = app(
            HetHanThanhToanService::class
        )->quetDonHetHan();

        $this->info(
            'So don SePay da huy do het han: '
            . $soLuong
        );

    }
)->purpose(
    'Xu ly don SePay qua han va giai phong ton kho.'
);

// Kiem tra don het han moi phut.
Schedule::command(
    'aquastore:xu-ly-don-sepay-het-han'
)
    ->everyMinute()
    ->withoutOverlapping();