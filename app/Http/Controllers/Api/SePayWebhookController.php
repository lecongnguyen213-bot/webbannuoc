<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ThanhToan\XuLyThanhToanOnlineSePayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class SePayWebhookController extends Controller
{
    public function nhanWebhook(
        Request $request,
        XuLyThanhToanOnlineSePayService $xuLySePay
    ): JsonResponse {

        // Kiem tra API key.
        $apiKey = trim(
            (string) config(
                'services.sepay.webhook_api_key',
                ''
            )
        );

        if ($apiKey === '') {

            return response()->json([
                'success' => false,
                'message' => 'Webhook chưa được cấu hình.',
            ], 503);
        }

        // Kiem tra Authorization.
        $authorization = trim(
            (string) $request->header(
                'Authorization',
                ''
            )
        );

        if (
            !preg_match(
                '/^Apikey\s+(.+)$/i',
                $authorization,
                $matches
            )
            || !hash_equals(
                $apiKey,
                trim($matches[1])
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Không được phép truy cập.',
            ], 401);
        }

        // Chi chap nhan JSON.
        if (!$request->isJson()) {

            return response()->json([
                'success' => false,
                'message' => 'Yêu cầu phải sử dụng JSON.',
            ], 415);
        }

        // Kiem tra payload SePay.
        $validator = Validator::make(
            $request->all(),
            [
                'id' => [
                    'required',
                    'integer',
                    'min:1',
                ],

                'gateway' => [
                    'required',
                    'string',
                    'max:50',
                ],

                'transactionDate' => [
                    'required',
                    'string',
                    'max:50',
                ],

                'accountNumber' => [
                    'required',
                    'string',
                    'max:50',
                ],

                'code' => [
                    'nullable',
                    'string',
                    'max:100',
                ],

                'content' => [
                    'required',
                    'string',
                    'max:2000',
                ],

                'transferType' => [
                    'required',
                    'in:in,out',
                ],

                'transferAmount' => [
                    'required',
                    'numeric',
                    'gt:0',
                    'decimal:0,2',
                    'max:9999999999999.99',
                ],

                'referenceCode' => [
                    'nullable',
                    'string',
                    'max:100',
                ],

                'description' => [
                    'nullable',
                    'string',
                    'max:5000',
                ],
            ]
        );

        if ($validator->fails()) {

            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu webhook không hợp lệ.',
            ], 422);
        }

        $duLieu = $validator->validated();

        // Giao dich tien ra khong phai thanh toan don.
        if ($duLieu['transferType'] !== 'in') {

            return response()->json([
                'success' => true,
                'message' => 'Đã bỏ qua giao dịch tiền ra.',
            ], 200);
        }

        // Kiem tra tai khoan nhan tien.
        $soTaiKhoan = trim(
            (string) config(
                'services.vietqr.account_number',
                ''
            )
        );

        if (
            $soTaiKhoan === ''
            || !hash_equals(
                $soTaiKhoan,
                trim((string) $duLieu['accountNumber'])
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản nhận không hợp lệ.',
            ], 422);
        }

        try {

            // Service moi tu phan loai online va COD.
            $ketQua = $xuLySePay->xuLy($duLieu);

            return response()->json([
                'success' =>
                    (bool) ($ketQua['success'] ?? false),

                'message' =>
                    $ketQua['message']
                    ?? 'Đã tiếp nhận giao dịch.',

                'trang_thai' =>
                    $ketQua['trang_thai'] ?? null,

            ], ($ketQua['success'] ?? false) ? 200 : 422);

        } catch (Throwable $exception) {

            // Khong ghi API key hoac payload nhay cam.
            Log::error('Loi xu ly webhook SePay', [
                'exception' => get_class($exception),

                'sepay_id' => $duLieu['id'] ?? null,
            ]);

            return response()->json([
                'success' => false,

                'message' =>
                    'Hệ thống chưa xử lý được giao dịch.',

            ], 503);
        }
    }
}