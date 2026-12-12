<?php

namespace App\Http\Controllers;

use App\Services\TuVanSanPhamSqlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatTuVanController extends Controller
{
    public function hoi(Request $request, TuVanSanPhamSqlService $service): JsonResponse
    {
        $validated = $request->validate([
            'tin_nhan' => ['required', 'string', 'max:1000'],
        ]);

        $traLoi = $service->tuVan($validated['tin_nhan']);

        return response()->json([
            'tra_loi' => $traLoi,
        ]);
    }
}