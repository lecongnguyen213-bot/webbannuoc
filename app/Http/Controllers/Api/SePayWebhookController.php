<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ThanhToan\XuLyWebhookSePayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Throwable;

class SePayWebhookController extends Controller
{
    public function nhanWebhook(
        Request $request,
        XuLyWebhookSePayService $xuLySePay
    ): JsonResponse {
        // 1. Kiểm tra API Key.
        $apiKey = trim(
            (string) config('services.sepay.webhook_api_key', '')
        );

        if ($apiKey === '') {
            return response()->json([
                'success' => false,
                'message' => 'Webhook chưa được cấu hình.',
            ], 503);
        }

        // 2. Xác thực Authorization: Apikey {API_KEY}
        $authorization = trim(
            (string) $request->header('Authorization', '')
        );

        if (!preg_match('/^Apikey\s+(.+)$/i', $authorization, $matches)) {
            return response()->json([
                'success' => false,
                'message' => 'Không được phép truy cập.',
            ], 401);
        }

        if (!hash_equals($apiKey, trim($matches[1]))) {
            return response()->json([
                'success' => false,
                'message' => 'Không được phép truy cập.',
            ], 401);
        }

        // 3. Chỉ chấp nhận JSON.
        if (!$request->isJson()) {
            return response()->json([
                'success' => false,
                'message' => 'Yêu cầu phải sử dụng JSON.',
            ], 415);
        }

        // 4. Kiểm tra dữ liệu SePay.
        $validator = Validator::make($request->all(), [
            'id' => ['required', 'integer', 'min:1'],
            'gateway' => ['required', 'string', 'max:50'],
            'transactionDate' => ['required', 'string', 'max:50'],
            'accountNumber' => ['required', 'string', 'max:50'],
            'code' => ['nullable', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:2000'],
            'transferType' => ['required', 'in:in,out'],
            'transferAmount' => [
                'required',
                'numeric',
                'gt:0',
                'decimal:0,2',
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
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Dữ liệu webhook không hợp lệ.',
            ], 422);
        }

        $duLieu = $validator->validated();

        // 5. Chỉ tiếp nhận tiền vào.
        if ($duLieu['transferType'] !== 'in') {
            return response()->json([
                'success' => false,
                'message' => 'Không phải giao dịch tiền vào.',
            ], 422);
        }

        // 6. Đối chiếu tài khoản nhận tiền.
        $soTaiKhoan = trim(
            (string) config('services.vietqr.account_number', '')
        );

        if (
            $soTaiKhoan === '' ||
            !hash_equals(
                $soTaiKhoan,
                trim((string) $duLieu['accountNumber'])
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Tài khoản nhận không hợp lệ.',
            ], 422);
        }

        // 7. Gọi Service xử lý giao dịch.
        try {
            $ketQua = $xuLySePay->xuLy($duLieu);

            return response()->json([
                'success' => (bool) ($ketQua['success'] ?? false),
                'message' => $ketQua['message']
                    ?? 'Đã tiếp nhận giao dịch.',
                'trang_thai' => $ketQua['trang_thai'] ?? null,
            ], ($ketQua['success'] ?? false) ? 200 : 422);

        } catch (Throwable $e) {
            // Không ghi API Key hoặc toàn bộ payload vào log.
            Log::error('Lỗi xử lý webhook SePay', [
                'exception' => get_class($e),
                'sepay_id' => $duLieu['id'] ?? null,
            ]);

            // HTTP 503 để phía gửi có thể thử lại.
            return response()->json([
                'success' => false,
                'message' => 'Hệ thống chưa xử lý được giao dịch.',
            ], 503);
        }
    }
}
