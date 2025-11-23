<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopOrder;
use App\Models\ShopOrderItem;
use App\Models\ShopCustomer;
use App\Models\ShopProduct;
use App\Models\ShopProductVariant;
use App\Models\ShopVoucher;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(Request $request)
    {
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('frontend.cart.index')->with('error', 'Giỏ hàng của bạn đang trống.');
        }
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        $user = Auth::user();
        $customer = $user ? ShopCustomer::where('user_id', $user->id)->with('user')->first() : null;
        return view('frontend.checkout.index', compact('cart', 'total', 'customer'));
    }

    /**
     * AJAX apply voucher
     */
    public function applyVoucher(Request $request)
    {
        try {
            Log::info('Voucher Apply Request', [
                'input_code' => $request->voucher_code,
                'cart_count' => count(session('cart', [])),
                'user_id' => Auth::id(),
                'customer_exists' => Auth::user()?->customer ? 'Yes' : 'No'
            ]);

            $request->validate([
                'voucher_code' => 'required|string|max:50',
            ]);

            $cart = session('cart', []);
            if (empty($cart)) {
                Log::warning('Voucher apply failed: Empty cart');
                return response()->json(['error' => 'Giỏ hàng trống.'], 400);
            }

            $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
            $inputCode = trim($request->voucher_code);
            $voucherCode = strtoupper($inputCode);

            // Debug: Log all available vouchers
            $allVouchers = ShopVoucher::where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->get()
                ->map(function ($v) {
                    return [
                        'code' => $v->voucher_code,
                        'upper_code' => strtoupper($v->voucher_code),
                        'start_date' => $v->start_date,
                        'end_date' => $v->end_date,
                        'max_uses' => $v->max_uses,
                        'uses' => $v->uses,
                        'is_active' => $v->is_active
                    ];
                });

            Log::info('Available Vouchers', $allVouchers->toArray());

            // Case-insensitive search với điều kiện đầy đủ
            $voucher = ShopVoucher::whereRaw('UPPER(voucher_code) = ?', [$voucherCode])
                ->where('start_date', '<=', now())
                ->where('end_date', '>=', now())
                ->where('is_active', true)
                ->first();

            Log::info('Voucher Search Result', [
                'searched_code' => $voucherCode,
                'found' => $voucher ? $voucher->voucher_code : 'Not found',
                'voucher_details' => $voucher ? [
                    'code' => $voucher->voucher_code,
                    'start' => $voucher->start_date,
                    'end' => $voucher->end_date,
                    'max_uses' => $voucher->max_uses,
                    'current_uses' => $voucher->uses,
                    'is_active' => $voucher->is_active
                ] : null
            ]);

            if (!$voucher) {
                return response()->json([
                    'error' => 'Mã voucher không tồn tại, đã hết hạn hoặc không hoạt động.'
                ], 400);
            }

            // Check max uses global
            if ($voucher->max_uses && $voucher->uses >= $voucher->max_uses) {
                return response()->json(['error' => 'Voucher đã hết lượt sử dụng.'], 400);
            }

            // Check customer
            $user = Auth::user();
            if (!$user || !$user->customer) {
                return response()->json(['error' => 'Vui lòng cập nhật thông tin khách hàng.'], 400);
            }

            // Check user max uses
            $usedByUser = ShopOrder::where('customer_id', $user->customer->id)
                ->where('voucher_code', $voucher->voucher_code)
                ->count();

            if ($usedByUser >= $voucher->max_uses_user) {
                return response()->json([
                    'error' => 'Bạn đã sử dụng hết số lần cho phép của voucher này.'
                ], 400);
            }

            // Tính discount
            if ($voucher->is_fixed) {
                $discount = min($voucher->discount_amount, $subtotal);
            } else {
                $discount = $subtotal * ($voucher->discount_amount / 100);
            }

            // Save session
            session(['applied_voucher' => [
                'code' => $voucher->voucher_code,
                'discount' => $discount,
                'voucher' => $voucher,
            ]]);

            Log::info('Voucher Applied Successfully', [
                'code' => $voucher->voucher_code,
                'discount' => $discount,
                'final_total' => $subtotal - $discount,
                'customer_id' => $user->customer->id
            ]);

            return response()->json([
                'success' => true,
                'discount' => number_format($discount, 0, ',', '.'),
                'final_total' => number_format($subtotal - $discount, 0, ',', '.'),
                'message' => 'Áp dụng voucher thành công! Giảm ' . number_format($discount, 0, ',', '.') . ' VNĐ.'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Voucher Validation Error', ['errors' => $e->errors()]);
            return response()->json(['error' => 'Dữ liệu không hợp lệ: ' . implode(', ', $e->errors()['voucher_code'] ?? [])], 400);
        } catch (\Exception $e) {
            Log::error('Voucher Apply Exception', [
                'message' => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return response()->json(['error' => 'Lỗi hệ thống: ' . $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:cash,card,transfer,momo,vnpay',
            'notes' => 'nullable|string|max:500',
        ]);
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('frontend.cart.index')->with('error', 'Giỏ hàng trống.');
        }
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login')->with('error', 'Vui lòng đăng nhập để đặt hàng.');
        }
        $customer = $user->customer;
        if (!$customer) {
            return redirect()->route('frontend.my-account.edit')->with('error', 'Vui lòng cập nhật thông tin khách hàng trước khi đặt hàng.');
        }
        // Tính subtotal
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        // Áp dụng voucher từ session
        $appliedVoucher = session('applied_voucher', null);
        $discount = $appliedVoucher ? $appliedVoucher['discount'] : 0;
        $voucherCode = $appliedVoucher ? $appliedVoucher['code'] : null;

        // Double-check voucher & increment uses
        if ($appliedVoucher && $appliedVoucher['voucher']) {
            $voucher = $appliedVoucher['voucher'];
            if ($voucher->max_uses) {
                $voucher->increment('uses');
            }
        }

        $finalTotal = $subtotal - $discount;

        // Tạo order
        $order = ShopOrder::create([
            'customer_id' => $customer->id,
            'order_code' => 'ORD-' . Str::upper(Str::random(8)),
            'total_amount' => $finalTotal,
            'discount_amount' => $discount,
            'voucher_code' => $voucherCode,
            'status' => 'pending',
            'shipping_address' => $request->shipping_address ?? $customer->shipping_address,
            'billing_address' => $request->billing_address ?? $customer->billing_address,
            'payment_method' => $request->payment_method,
            'notes' => $request->notes,
            'momo_trans_id' => null,
            'vnpay_trans_id' => null,
        ]);

        // Lưu items & giảm stock
        foreach ($cart as $key => $item) {
            [$product_id, $variant_id] = array_pad(explode('|', $key), 2, null);
            ShopOrderItem::create([
                'order_id' => $order->id,
                'product_id' => $product_id,
                'variant_id' => $variant_id,
                'quantity' => $item['quantity'],
                'price' => $item['price'],
            ]);
            if ($variant_id) {
                $variant = ShopProductVariant::find($variant_id);
                if ($variant) {
                    $variant->decrement('quantity', $item['quantity']);
                }
            } else {
                $product = ShopProduct::find($product_id);
                if ($product) {
                    $product->decrement('quantity', $item['quantity']);
                }
            }
        }

        // Xóa session
        session()->forget(['applied_voucher', 'cart']);

        // Redirect payment
        if ($request->payment_method === 'momo') {
            return redirect()->route('frontend.payment.momo.process', $order);
        }
        if ($request->payment_method === 'vnpay') {
            return redirect()->route('frontend.payment.vnpay.process', $order);
        }
        return redirect()
            ->route('frontend.orders.show', $order)
            ->with('success', 'Cảm ơn bạn đã đặt hàng, vui lòng chờ chúng tôi xác nhận. ' . ($discount > 0 ? 'Đã áp dụng giảm giá ' . number_format($discount, 0, ',', '.') . ' VNĐ.' : ''));
    }
}
