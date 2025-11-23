<?php

namespace App\Http\Controllers\Frontend\Payment;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\ShopOrder;

class VnpayPaymentController extends Controller
{
    /**
     * Gửi yêu cầu thanh toán VNPAY (Redirect GET)
     */
    public function processPayment(ShopOrder $order)
    {
        Log::info('🟢 Bắt đầu xử lý thanh toán VNPAY', [
            'order_id' => $order->id,
            'order_status' => $order->status ?? null,
        ]);

        if (!$order || $order->payment_method !== 'vnpay') {
            Log::warning('⚠️ Không tìm thấy order hợp lệ khi thanh toán VNPAY');
            return redirect()->route('frontend.cart.index')
                ->with('error', 'Không tìm thấy đơn hàng cần thanh toán.');
        }

        // 🧩 Lấy config VNPAY
        $vnp_TmnCode   = config('services.vnpay.tmn_code', env('VNPAY_TMN_CODE'));
        $vnp_HashSecret = config('services.vnpay.hash_secret', env('VNPAY_HASH_SECRET'));
        $vnp_Url      = config('services.vnpay.url', env('VNPAY_URL'));
        $vnp_ReturnUrl = config('services.vnpay.return_url', env('VNPAY_RETURN_URL'));

        Log::info('📦 Cấu hình VNPAY hiện tại', [
            'tmnCode' => $vnp_TmnCode,
            'url' => $vnp_Url,
            'returnUrl' => $vnp_ReturnUrl,
        ]);

        if (!$vnp_TmnCode || !$vnp_HashSecret || !$vnp_Url) {
            return back()->with('error', 'Cấu hình VNPAY chưa hợp lệ.');
        }

        // 🧮 Tạo dữ liệu đơn hàng
        $vnp_TxnRef = time() . '_' . $order->id;  // ID gửi VNPAY
        $vnp_Amount = (int) ($order->total_amount * 100);  // x100
        $vnp_OrderInfo = "Thanh toán đơn hàng #" . $order->id;
        $vnp_OrderType = 'other';
        $vnp_CreateDate = date('YmdHis');  // GMT+7 (VN time)
        $vnp_IpAddr = request()->ip();
        $vnp_Locale = 'vn';

        if ($vnp_Amount <= 0) {
            return back()->with('error', 'Tổng tiền đơn hàng không hợp lệ.');
        }

        // 🔐 Tạo params và hash (FIX: HMAC-SHA512, không MD5)
        $inputData = [
            "vnp_Version" => "2.1.0",
            "vnp_TmnCode" => $vnp_TmnCode,
            "vnp_Command" => "pay",
            "vnp_TxnRef" => $vnp_TxnRef,
            "vnp_IpAddr" => $vnp_IpAddr,
            "vnp_CreateDate" => $vnp_CreateDate,
            "vnp_CurrCode" => "VND",
            "vnp_Locale" => $vnp_Locale,
            "vnp_OrderInfo" => $vnp_OrderInfo,
            "vnp_OrderType" => $vnp_OrderType,
            "vnp_ReturnUrl" => $vnp_ReturnUrl,
            "vnp_Amount" => $vnp_Amount,
        ];

        // ✅ Sắp xếp theo key (asc)
        ksort($inputData);

        // ✅ Build query string (urlencode values, không encode keys)
        $query = "";
        $i = 0;
        $hashData = "";
        foreach ($inputData as $key => $value) {
            if ($i == 0) {
                $hashData .= urlencode($key) . "=" . urlencode($value);  // Docs: urlencode cả key & value cho hash
            } else {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            }
            $i++;
            $query .= urlencode($key) . "=" . urlencode($value) . '&';
        }
        $query = rtrim($query, '&');  // Loại & cuối

        // ✅ Hash: HMAC-SHA512 (FIX chính!)
        $vnp_SecureHash = hash_hmac('sha512', $hashData, $vnp_HashSecret);

        $vnpPayUrl = $vnp_Url . '?' . $query . '&vnp_SecureHash=' . $vnp_SecureHash;

        Log::info('🚀 Redirect đến VNPAY', [
            'payUrl' => $vnpPayUrl,
            'txnRef' => $vnp_TxnRef,
            'hashData_sample' => substr($hashData, 0, 50) . '...',  // Log partial để debug
            'secureHash' => $vnp_SecureHash,
        ]);

        return redirect()->away($vnpPayUrl);
    }

    /**
     * Helper: Verify hash từ VNPAY (FIX: HMAC-SHA512)
     */
    private function verifyHash(Request $request, $hashSecret)
    {
        $inputData = $request->all();
        $returnData = [];  // Chỉ lấy vnp_ params
        foreach ($inputData as $key => $value) {
            if (substr($key, 0, 4) == "vnp_") {
                $returnData[$key] = $inputData[$key];
            }
        }

        // ✅ Loại bỏ vnp_SecureHash trước khi tính
        $vnpSecureHash = $returnData['vnp_SecureHash'] ?? '';
        unset($returnData['vnp_SecureHash']);

        // ✅ Sắp xếp và build hashData
        ksort($returnData);
        $i = 0;
        $hashData = "";
        foreach ($returnData as $key => $value) {
            if ($i == 0) {
                $hashData .= urlencode($key) . "=" . urlencode($value);
            } else {
                $hashData .= '&' . urlencode($key) . "=" . urlencode($value);
            }
            $i++;
        }

        // ✅ Tính hash mới
        $vnpTranHash = hash_hmac('sha512', $hashData, $hashSecret);

        Log::info('🔍 Verify hash', [
            'received_hash' => $vnpSecureHash,
            'calculated_hash' => $vnpTranHash,
            'hashData_sample' => substr($hashData, 0, 50) . '...',
        ]);

        return hash_equals($vnpSecureHash, $vnpTranHash);
    }

    /**
     * VNPAY IPN callback (server-to-server, GET - FIX từ POST)
     */
    public function ipnCallback(Request $request)
    {
        Log::info('📨 VNPAY IPN callback (GET)', $request->all());

        $hashSecret = config('services.vnpay.hash_secret', env('VNPAY_HASH_SECRET'));
        // ✅ Verify hash
        if (!$this->verifyHash($request, $hashSecret)) {
            Log::error('❌ IPN: Hash không hợp lệ');
            return response()->json(['RspCode' => '97', 'Message' => 'Invalid signature'], 400);  // FIX: JSON theo docs
        }

        $vnp_ResponseCode = $request->vnp_ResponseCode ?? '';
        $vnp_TxnRef = $request->vnp_TxnRef ?? '';

        // ✅ Extract order_id từ vnp_TxnRef (format: time_ + order_id)
        $parts = explode('_', $vnp_TxnRef);
        $orderId = end($parts);
        if (!is_numeric($orderId)) {
            Log::warning('⚠️ IPN: vnp_TxnRef không hợp lệ: ' . $vnp_TxnRef);
            return response()->json(['RspCode' => '01', 'Message' => 'Invalid TxnRef'], 400);
        }

        $order = ShopOrder::find($orderId);

        if ($order && $order->payment_method === 'vnpay') {
            if ($vnp_ResponseCode == '00') {  // Success
                $order->update([
                    'status' => 'paid',
                    'vnpay_trans_id' => $request->vnp_TransactionNo ?? $vnp_TxnRef,
                ]);
                Log::info('✅ IPN: Cập nhật status paid cho order ' . $orderId);
                return response()->json(['RspCode' => '00', 'Message' => 'Confirm Success']);  // FIX: JSON
            } else {
                $order->update(['status' => 'failed']);
                Log::info('❌ IPN: Cập nhật status failed cho order ' . $orderId . ' (Code: ' . $vnp_ResponseCode . ')');
                return response()->json(['RspCode' => '02', 'Message' => 'Transaction failed']);  // FIX
            }
        } else {
            Log::warning('⚠️ IPN: Không tìm thấy order hợp lệ ' . $orderId);
            return response()->json(['RspCode' => '01', 'Message' => 'Order not found'], 400);
        }
    }

    /**
     * VNPAY return callback (user quay lại, GET - OK)
     */
    public function returnCallback(Request $request)
    {
        Log::info('↩️ VNPAY Return callback (GET)', $request->all());

        $hashSecret = config('services.vnpay.hash_secret', env('VNPAY_HASH_SECRET'));
        // ✅ Verify hash
        if (!$this->verifyHash($request, $hashSecret)) {
            Log::error('❌ Return: Hash không hợp lệ');
            return redirect()->route('frontend.orders.index')->with('error', 'Dữ liệu callback không hợp lệ.');
        }

        $vnp_ResponseCode = $request->vnp_ResponseCode ?? '';
        $vnp_Message = $request->vnp_Message ?? 'Unknown';
        $vnp_TxnRef = $request->vnp_TxnRef ?? '';

        // ✅ Extract order_id
        $parts = explode('_', $vnp_TxnRef);
        $orderId = end($parts);
        if (!is_numeric($orderId)) {
            Log::warning('⚠️ Return: vnp_TxnRef không hợp lệ: ' . $vnp_TxnRef);
            return redirect()->route('frontend.orders.index')->with('error', 'Không tìm thấy đơn hàng.');
        }

        $order = ShopOrder::find($orderId);

        if (!$order || $order->payment_method !== 'vnpay') {
            Log::warning('⚠️ Return: Không tìm thấy order hợp lệ ' . $orderId);
            return redirect()->route('frontend.orders.index')->with('error', 'Không tìm thấy đơn hàng.');
        }

        if ($vnp_ResponseCode == '00') {
            // ✅ Chỉ update nếu chưa paid (tránh duplicate từ IPN)
            if ($order->status !== 'paid') {
                $order->update([
                    'status' => 'paid',
                    'vnpay_trans_id' => $request->vnp_TransactionNo ?? $vnp_TxnRef,
                ]);
            }
            Log::info('✅ Return: Cập nhật status paid cho order ' . $orderId);
            return redirect()->route('frontend.orders.show', $order)
                ->with('success', 'Thanh toán VNPAY thành công! Trạng thái đơn hàng đã được cập nhật.');
        } else {
            if ($order->status !== 'failed') {
                $order->update(['status' => 'failed']);
            }
            Log::info('❌ Return: Cập nhật status failed cho order ' . $orderId . ' (Code: ' . $vnp_ResponseCode . ')');
            return redirect()->route('frontend.orders.show', $order)
                ->with('error', 'Thanh toán không thành công: ' . $vnp_Message . ' (Code: ' . $vnp_ResponseCode . ')');
        }
    }
}
