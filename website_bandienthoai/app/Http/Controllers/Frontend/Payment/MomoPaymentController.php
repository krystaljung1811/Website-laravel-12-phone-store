<?php

namespace App\Http\Controllers\Frontend\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Models\ShopOrder;

class MomoPaymentController extends Controller
{
    /**
     * Gửi yêu cầu thanh toán MoMo
     */
    public function processPayment(ShopOrder $order)
    {
        Log::info('🟢 Bắt đầu xử lý thanh toán MoMo', [
            'order_id' => $order->id,
            'order_status' => $order->status ?? null,
        ]);

        if (!$order) {
            Log::warning('⚠️ Không tìm thấy order khi thanh toán MoMo');
            return redirect()->route('frontend.cart.index')
                ->with('error', 'Không tìm thấy đơn hàng cần thanh toán.');
        }

        // 🧩 Lấy config MoMo
        $endpoint     = config('services.momo.endpoint', env('MOMO_ENDPOINT'));
        $partnerCode  = config('services.momo.partner_code', env('MOMO_PARTNER_CODE'));
        $accessKey    = config('services.momo.access_key', env('MOMO_ACCESS_KEY'));
        $secretKey    = config('services.momo.secret_key', env('MOMO_SECRET_KEY'));
        $ipnUrl       = config('services.momo.ipn_url', env('MOMO_IPN_URL'));
        $redirectUrl  = config('services.momo.return_url', env('MOMO_RETURN_URL'));

        Log::info('📦 Cấu hình MoMo hiện tại', [
            'endpoint' => $endpoint,
            'partnerCode' => $partnerCode,
            'ipnUrl' => $ipnUrl,
            'redirectUrl' => $redirectUrl,
        ]);

        if (!$endpoint) {
            return back()->with('error', 'Cấu hình MoMo chưa hợp lệ.');
        }

        // 🧮 Tạo dữ liệu đơn hàng
        $orderId = time() . '_' . $order->id;  // ID gửi MoMo (không dùng để tìm order nữa)
        $requestId = $orderId;
        $amount = (int) $order->total_amount;
        $orderInfo = "Thanh toán đơn hàng #" . $order->id;
        $requestType = 'payWithATM';
        // ✅ Sử dụng extraData để lưu order_id thực (base64 để an toàn)
        $extraData = base64_encode($order->id);

        if ($amount <= 0) {
            return back()->with('error', 'Tổng tiền đơn hàng không hợp lệ.');
        }

        // 🔐 Tạo chữ ký
        $rawHash = "accessKey=$accessKey&amount=$amount&extraData=$extraData"
            . "&ipnUrl=$ipnUrl&orderId=$orderId&orderInfo=$orderInfo"
            . "&partnerCode=$partnerCode&redirectUrl=$redirectUrl"
            . "&requestId=$requestId&requestType=$requestType";
        $signature = hash_hmac('sha256', $rawHash, $secretKey);

        $data = [
            'partnerCode' => $partnerCode,
            'partnerName' => 'MoMo Payment',
            'storeId' => 'MomoTestStore',
            'requestId' => $requestId,
            'amount' => $amount,
            'orderId' => $orderId,
            'orderInfo' => $orderInfo,
            'redirectUrl' => $redirectUrl,
            'ipnUrl' => $ipnUrl,
            'lang' => 'vi',
            'extraData' => $extraData,  // ✅ Gửi extraData
            'requestType' => $requestType,
            'signature' => $signature,
        ];

        Log::info('🚀 Gửi request sang MoMo', [
            'endpoint' => $endpoint,
            'data' => $data
        ]);

        try {
            $response = Http::post($endpoint, $data);
            $json = $response->json();

            Log::info('📬 Phản hồi từ MoMo', ['response' => $json]);

            if (isset($json['payUrl'])) {
                return redirect()->away($json['payUrl']);
            }

            return back()->with('error', $json['message'] ?? 'Không thể tạo liên kết thanh toán MoMo.');
        } catch (\Exception $e) {
            Log::error('❌ Lỗi khi gọi API MoMo', ['message' => $e->getMessage()]);
            return back()->with('error', 'Gặp lỗi khi kết nối với MoMo.');
        }
    }

    /**
     * Helper: Verify signature từ MoMo (tùy chọn, tăng security)
     */
    private function verifySignature(Request $request, $secretKey)
    {
        $rawHash = "accessKey=" . config('services.momo.access_key') . "&amount=" . $request->amount .
            "&extraData=" . $request->extraData . "&message=" . $request->message .
            "&orderId=" . $request->orderId . "&orderInfo=" . $request->orderInfo .
            "&orderType=" . $request->orderType . "&partnerCode=" . config('services.momo.partner_code') .
            "&payType=" . $request->payType . "&requestId=" . $request->requestId .
            "&responseTime=" . $request->responseTime . "&resultCode=" . $request->resultCode .
            "&transId=" . $request->transId;
        $signature = hash_hmac('sha256', $rawHash, $secretKey);
        return hash_equals($request->signature, $signature);
    }

    /**
     * MoMo IPN callback (server-to-server, ưu tiên dùng cái này)
     */
    public function ipnCallback(Request $request)
    {
        Log::info('📨 MoMo IPN callback', $request->all());

        $secretKey = config('services.momo.secret_key', env('MOMO_SECRET_KEY'));
        // ✅ Verify signature (nếu không verify, có thể bị fake)
        if (!$this->verifySignature($request, $secretKey)) {
            Log::error('❌ IPN: Signature không hợp lệ');
            return response()->json(['message' => 'Invalid signature'], 400);
        }

        $resultCode = $request->resultCode;
        $extraData = $request->extraData;

        // ✅ Decode extraData để lấy order_id thực
        if (!$extraData || !($orderId = base64_decode($extraData)) || !is_numeric($orderId)) {
            Log::warning('⚠️ IPN: extraData không hợp lệ: ' . $extraData);
            return response()->json(['message' => 'Invalid extraData'], 400);
        }

        $order = ShopOrder::find($orderId);

        if ($order && $order->payment_method === 'momo') {  // Kiểm tra method
            if ($resultCode == 0) {
                $order->update([
                    'status' => 'paid',
                    'momo_trans_id' => $request->transId ?? null,  // Lưu transId
                ]);
                Log::info('✅ IPN: Cập nhật status paid cho order ' . $orderId);
            } else {
                $order->update(['status' => 'failed']);
                Log::info('❌ IPN: Cập nhật status failed cho order ' . $orderId);
            }
        } else {
            Log::warning('⚠️ IPN: Không tìm thấy order hợp lệ ' . $orderId);
        }

        return response()->json(['message' => 'IPN received']);
    }

    /**
     * MoMo return callback (user quay lại, UI)
     */
    public function returnCallback(Request $request)
    {
        Log::info('↩️ MoMo Return callback', $request->all());

        $secretKey = config('services.momo.secret_key', env('MOMO_SECRET_KEY'));
        // ✅ Verify signature
        if (!$this->verifySignature($request, $secretKey)) {
            Log::error('❌ Return: Signature không hợp lệ');
            return redirect()->route('frontend.orders.index')->with('error', 'Dữ liệu callback không hợp lệ.');
        }

        $resultCode = $request->resultCode;
        $message = $request->message;
        $extraData = $request->extraData;

        // ✅ Decode extraData để lấy order_id thực
        if (!$extraData || !($orderId = base64_decode($extraData)) || !is_numeric($orderId)) {
            Log::warning('⚠️ Return: extraData không hợp lệ: ' . $extraData);
            return redirect()->route('frontend.orders.index')->with('error', 'Không tìm thấy đơn hàng.');
        }

        $order = ShopOrder::find($orderId);

        if (!$order || $order->payment_method !== 'momo') {
            Log::warning('⚠️ Return: Không tìm thấy order hợp lệ ' . $orderId);
            return redirect()->route('frontend.orders.index')->with('error', 'Không tìm thấy đơn hàng.');
        }

        if ($resultCode == 0) {
            $order->update([
                'status' => 'paid',
                'momo_trans_id' => $request->transId ?? null,  // Lưu transId
            ]);
            Log::info('✅ Return: Cập nhật status paid cho order ' . $orderId);
            return redirect()->route('frontend.orders.show', $order)
                ->with('success', 'Thanh toán MoMo thành công! Trạng thái đơn hàng đã được cập nhật.');
        } else {
            $order->update(['status' => 'failed']);
            Log::info('❌ Return: Cập nhật status failed cho order ' . $orderId);
            return redirect()->route('frontend.orders.show', $order)
                ->with('error', 'Thanh toán không thành công: ' . ($message ?? 'Lỗi không xác định'));
        }
    }
}
