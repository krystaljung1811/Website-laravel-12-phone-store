<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $statuses = ['pending', 'paid', 'failed', 'confirmed', 'shipped', 'delivered', 'completed', 'cancelled'];
        $status = $request->get('status');
        $search = $request->get('search');

        // ✅ 1. Eager Load thêm 'items.product' để lấy ảnh và tên sản phẩm hiển thị ra bảng
        $query = ShopOrder::with(['customer.user', 'items.product'])->latest();

        if (!empty($status)) {
            $query->where('status', $status);
        }

        // ✅ 2. Tìm kiếm: Mã đơn HOẶC Tên sản phẩm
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

        $orders = $query->paginate(10)->appends($request->only(['status', 'search']));

        // Đếm số lượng theo trạng thái
        $statusCounts = [];
        foreach ($statuses as $statusName) {
            $statusCounts[$statusName] = ShopOrder::where('status', $statusName)->count();
        }

        return view('backend.admin.orders.index', compact(
            'orders',
            'statuses',
            'status',
            'search',
            'statusCounts'
        ));
    }
    public function show(ShopOrder $order)
    {
        $order->load('items.product', 'customer.user');
        return view('backend.admin.orders.show', compact('order'));
    }

    // ✅ Cập nhật confirm: Từ 'pending' hoặc 'paid' → 'confirmed'
    public function confirm(ShopOrder $order)
    {
        if (!in_array($order->status, ['pending', 'paid'])) {
            return redirect()->back()->with('error', 'Đơn hàng không thể xác nhận. Chỉ áp dụng cho pending hoặc paid.');
        }
        $order->update(['status' => 'confirmed']);
        return redirect()->route('backend.admin.orders.show', $order)->with('success', 'Đã xác nhận đơn hàng.');
    }

    public function ship(ShopOrder $order)
    {
        if ($order->status !== 'confirmed') {
            return redirect()->back()->with('error', 'Đơn hàng không thể giao. Phải ở trạng thái confirmed.');
        }
        $order->update(['status' => 'shipped']);
        return redirect()->route('backend.admin.orders.show', $order)->with('success', 'Đã chuyển sang giao hàng.');
    }

    // ✅ Thêm method complete: Từ 'delivered' → 'completed'
    public function complete(ShopOrder $order)
    {
        if ($order->status !== 'delivered') {
            return redirect()->back()->with('error', 'Đơn hàng không thể hoàn thành. Phải ở trạng thái delivered.');
        }
        $order->update(['status' => 'completed']);
        return redirect()->route('backend.admin.orders.show', $order)->with('success', 'Đã hoàn thành đơn hàng.');
    }

    // ✅ Thêm method cancel: Bất kỳ (trước completed) → 'cancelled'
    public function cancel(ShopOrder $order)
    {
        if (in_array($order->status, ['completed', 'cancelled'])) {
            return redirect()->back()->with('error', 'Đơn hàng không thể hủy. Đã hoàn thành hoặc hủy rồi.');
        }
        $order->update(['status' => 'cancelled']);
        return redirect()->route('backend.admin.orders.show', $order)->with('success', 'Đã hủy đơn hàng.');
    }

    public function destroy(ShopOrder $order)
    {
        $order->delete();
        return redirect()->route('backend.admin.orders.index')->with('success', 'Đã xóa đơn hàng.');
    }
}
