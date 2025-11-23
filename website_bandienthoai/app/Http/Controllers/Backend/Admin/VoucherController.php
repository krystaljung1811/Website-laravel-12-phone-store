<?php

namespace App\Http\Controllers\Backend\Admin;

use App\Http\Controllers\Controller;
use App\Models\ShopVoucher;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index()
    {
        $vouchers = ShopVoucher::withTrashed()->paginate(10);
        return view('backend.admin.vouchers.index', compact('vouchers'));
    }

    public function create()
    {
        return view('backend.admin.vouchers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'voucher_code' => 'required|unique:shop_vouchers,voucher_code',
            'voucher_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:0,1', // Chỉ chấp nhận 0 hoặc 1
            'discount_amount' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:0',
            'max_uses_user' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $data = $request->only([
            'voucher_code',
            'voucher_name',
            'description',
            'type',
            'discount_amount',
            'max_uses',
            'max_uses_user',
            'start_date',
            'end_date'
        ]);
        $data['is_fixed'] = $request->type == 0; // 0 = fixed, 1 = percentage
        $data['uses'] = 0; // Khởi tạo uses = 0

        ShopVoucher::create($data);

        return redirect()->route('backend.admin.vouchers.index')->with('success', 'Thêm voucher thành công!');
    }

    public function show(ShopVoucher $voucher)
    {
        return view('backend.admin.vouchers.show', compact('voucher'));
    }

    public function edit(ShopVoucher $voucher)
    {
        return view('backend.admin.vouchers.edit', compact('voucher'));
    }

    public function update(Request $request, ShopVoucher $voucher)
    {
        $request->validate([
            'voucher_code' => 'required|unique:shop_vouchers,voucher_code,' . $voucher->id,
            'voucher_name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:0,1',
            'discount_amount' => 'required|numeric|min:0',
            'max_uses' => 'nullable|integer|min:0',
            'max_uses_user' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $data = $request->only([
            'voucher_code',
            'voucher_name',
            'description',
            'type',
            'discount_amount',
            'max_uses',
            'max_uses_user',
            'start_date',
            'end_date'
        ]);
        $data['is_fixed'] = $request->type == 0;

        $voucher->update($data);

        return redirect()->route('backend.admin.vouchers.index')->with('success', 'Cập nhật voucher thành công!');
    }

    public function destroy(ShopVoucher $voucher)
    {
        $voucher->delete();
        return redirect()->route('backend.admin.vouchers.index')->with('success', 'Xóa voucher thành công!');
    }
}
