<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopOrder;
use App\Models\ShopOrderItem;
use App\Models\ShopProduct;
use App\Models\User;
use App\Models\ShopCustomer;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\OrdersExport;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $fromDate = $request->input('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status', '');

        $startDate = Carbon::parse($fromDate)->startOfDay();
        $endDate = Carbon::parse($toDate)->endOfDay();

        // ✅ Tổng đơn hàng (tất cả trạng thái)
        $ordersCountQuery = ShopOrder::whereBetween('created_at', [$startDate, $endDate]);
        if ($status && $status !== '') {
            $ordersCountQuery->where('status', $status);
        }
        $ordersCount = $ordersCountQuery->count();

        // ✅ Doanh thu từ các đơn hàng đã thanh toán
        $revenueQuery = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($status && in_array($status, ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])) {
            $revenueQuery->where('status', $status);
        }
        $revenue = $revenueQuery->sum('total_amount');

        // ✅ So sánh doanh thu
        $todayRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereDate('created_at', Carbon::today())->sum('total_amount');

        $yesterdayRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereDate('created_at', Carbon::yesterday())->sum('total_amount');

        $thisMonthRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->sum('total_amount');

        $lastMonthRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->sum('total_amount');

        $thisYearRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereYear('created_at', Carbon::now()->year)->sum('total_amount');

        $lastYearRevenue = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereYear('created_at', Carbon::now()->subYear()->year)->sum('total_amount');

        // ✅ Đếm số lượng đơn hàng theo trạng thái
        $statuses = ['pending', 'paid', 'failed', 'confirmed', 'shipped', 'delivered', 'completed'];
        $counts = [];
        foreach ($statuses as $st) {
            $counts['orders' . ucfirst($st)] = ShopOrder::where('status', $st)
                ->whereBetween('created_at', [$startDate, $endDate])->count();
        }

        // ✅ Danh sách đơn hàng (phân trang)
        $ordersQuery = ShopOrder::with('customer.user')
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($status && $status !== '') {
            $ordersQuery->where('status', $status);
        }
        $orders = $ordersQuery->orderBy('created_at', 'desc')->paginate(10);

        // ✅ TOP 3 SẢN PHẨM BÁN CHẠY NHẤT (dựa trên quantity, chỉ đơn completed/paid, trong khoảng thời gian)
        $topProducts = ShopOrderItem::select(
            'shop_products.id as product_id',
            'shop_products.product_name',
            DB::raw('SUM(shop_order_items.quantity) as total_quantity'),
            DB::raw('SUM(shop_order_items.price * shop_order_items.quantity) as total_revenue')
        )
            ->join('shop_orders', 'shop_order_items.order_id', '=', 'shop_orders.id')
            ->join('shop_products', 'shop_order_items.product_id', '=', 'shop_products.id')
            ->whereIn('shop_orders.status', ['paid', 'completed'])
            ->whereBetween('shop_orders.created_at', [$startDate, $endDate])
            ->groupBy('shop_products.id', 'shop_products.product_name')
            ->orderBy('total_quantity', 'desc')
            ->limit(3)
            ->get();

        // ✅ TOP 3 USER MUA HÀNG NHIỀU NHẤT (dựa trên quantity, chỉ đơn completed/paid, trong khoảng thời gian)
        $topUsers = ShopOrderItem::select(
            'users.id as user_id',
            'users.first_name',
            'users.last_name',
            DB::raw('SUM(shop_order_items.quantity) as total_quantity'),
            DB::raw('SUM(shop_order_items.price * shop_order_items.quantity) as total_revenue')
        )
            ->join('shop_orders', 'shop_order_items.order_id', '=', 'shop_orders.id')
            ->join('shop_customers', 'shop_orders.customer_id', '=', 'shop_customers.id')
            ->join('users', 'shop_customers.user_id', '=', 'users.id')
            ->whereIn('shop_orders.status', ['paid', 'completed'])
            ->whereBetween('shop_orders.created_at', [$startDate, $endDate])
            ->groupBy('users.id', 'users.first_name', 'users.last_name')
            ->orderBy('total_quantity', 'desc')
            ->limit(3)
            ->get();

        return view('backend.admin.reports.index', array_merge([
            'ordersCount' => $ordersCount,
            'revenue' => $revenue,
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'orders' => $orders,
            'todayRevenue' => $todayRevenue,
            'yesterdayRevenue' => $yesterdayRevenue,
            'thisMonthRevenue' => $thisMonthRevenue,
            'lastMonthRevenue' => $lastMonthRevenue,
            'thisYearRevenue' => $thisYearRevenue,
            'lastYearRevenue' => $lastYearRevenue,
            'status' => $status,
            // ✅ Thêm top products và users
            'topProducts' => $topProducts,
            'topUsers' => $topUsers,
        ], $counts));
    }

    // ✅ Xuất PDF (đã fix hiển thị tiếng Việt)
    public function exportPdf(Request $request)
    {
        $fromDate = $request->input('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status', '');

        $startDate = Carbon::parse($fromDate)->startOfDay();
        $endDate = Carbon::parse($toDate)->endOfDay();

        $ordersQuery = ShopOrder::with('customer.user')
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($status && $status !== '') {
            $ordersQuery->where('status', $status);
        }
        $orders = $ordersQuery->orderBy('created_at', 'desc')->get();

        $revenueQuery = ShopOrder::whereIn('status', ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])
            ->whereBetween('created_at', [$startDate, $endDate]);
        if ($status && in_array($status, ['paid', 'confirmed', 'shipped', 'delivered', 'completed'])) {
            $revenueQuery->where('status', $status);
        }
        $revenue = $revenueQuery->sum('total_amount');

        $ordersCount = ShopOrder::whereBetween('created_at', [$startDate, $endDate])
            ->when($status && $status !== '', fn($query) => $query->where('status', $status))
            ->count();

        // ⚡ Xuất PDF với font DejaVu Sans (hỗ trợ tiếng Việt)
        $pdf = Pdf::loadView('backend.admin.reports.pdf', compact(
            'orders',
            'fromDate',
            'toDate',
            'revenue',
            'ordersCount'
        ))->setOptions([
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true,
            'defaultFont' => 'DejaVu Sans',
        ])->setPaper('a4', 'portrait');

        return $pdf->download('report-' . date('Y-m-d') . '.pdf');
    }

    // ✅ Xuất Excel
    public function exportExcel(Request $request)
    {
        $fromDate = $request->input('from_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $toDate = $request->input('to_date', Carbon::now()->format('Y-m-d'));
        $status = $request->input('status', '');

        return Excel::download(new OrdersExport($fromDate, $toDate, $status), 'bao-cao-don-hang-' . date('Y-m-d') . '.xlsx');
    }
}
