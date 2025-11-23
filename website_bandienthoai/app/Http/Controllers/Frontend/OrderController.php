<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        if (!$user) {
            return redirect()->route('login');
        }

        $statuses = ['pending', 'paid', 'failed', 'confirmed', 'shipped', 'delivered', 'cancelled'];
        $status = $request->get('status');
        $search = $request->get('search');
        $perPage = $request->get('per_page', 5);

        $customer = $user->customer;
        if (!$customer) {
            $orders = new LengthAwarePaginator([], 0, $perPage);
            return view('frontend.orders.index', compact('orders', 'statuses', 'status', 'search'))
                ->with('info', 'Chưa có thông tin khách hàng.');
        }

        // ✅ 1. Eager Load 'items.product' để lấy thông tin sản phẩm hiển thị ra view
        $query = $customer->orders()->with('items.product')->latest();

        // Lọc theo trạng thái
        if (!empty($status)) {
            $query->where('status', $status);
        }

        // ✅ 2. Logic tìm kiếm nâng cao: Mã đơn HOẶC Tên sản phẩm
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                // Tìm theo mã đơn
                $q->where('order_code', 'like', '%' . $search . '%')
                    // Tìm theo tên sản phẩm (trong bảng products thông qua items)
                    ->orWhereHas('items.product', function ($productQuery) use ($search) {
                        $productQuery->where('product_name', 'like', '%' . $search . '%');
                    });
            });
        }

        $orders = $query->paginate(5)->appends($request->only(['status', 'search']));

        return view('frontend.orders.index', compact('orders', 'statuses', 'status', 'search'));
    }

    public function show(ShopOrder $order)
    {
        $user = Auth::user();
        if (!$user || $order->customer->user_id !== $user->id) {
            abort(403, 'Bạn không có quyền xem đơn hàng này.');
        }

        $order->load('items.product', 'customer.user');

        return view('frontend.orders.show', compact('order'));
    }

    public function deliver(Request $request, ShopOrder $order)
    {
        $user = Auth::user();
        if (!$user || $order->customer->user_id !== $user->id) {
            abort(403, 'Bạn không có quyền thực hiện hành động này.');
        }

        if ($order->status !== 'shipped') {
            return redirect()->back()->with('error', 'Đơn hàng không thể nhận vì chưa ở trạng thái giao hàng.');
        }

        $order->update(['status' => 'delivered']);
        return redirect()->route('frontend.orders.show', $order)->with('success', 'Đơn hàng đã được nhận thành công.');
    }
}
