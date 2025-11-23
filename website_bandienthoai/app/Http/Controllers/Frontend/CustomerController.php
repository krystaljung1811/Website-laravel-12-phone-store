<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ShopCustomer;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class CustomerController extends Controller
{
    public function edit()
    {
        $user = Auth::user();
        /** @var \App\Models\ShopCustomer|null $customer */
        $customer = $user->customer;

        return view('frontend.my-account.index', compact('customer', 'user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();
        /** @var \App\Models\ShopCustomer|null $customer */
        $customer = $user->customer;

        $request->validate([
            'company' => 'nullable|string|max:255',
            'phone' => 'required|string|max:20',
            'billing_address' => 'required|string|max:500',
            'shipping_address' => 'required|string|max:500',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:20',
            'country' => 'required|string|max:100',
            'status' => 'boolean',
        ]);

        if (!$customer) {
            $customer = ShopCustomer::create([
                'user_id' => $user->id,
                'code' => 'CUST-' . strtoupper(substr($user->username, 0, 8)),
                'phone' => $request->phone,
                'billing_address' => $request->billing_address,
                'shipping_address' => $request->shipping_address,
                'city' => $request->city,
                'state' => $request->state,
                'postal_code' => $request->postal_code,
                'country' => $request->country,
                'status' => $request->status ?? 1,
            ]);
        } else {
            $customer->update($request->only([
                'phone',
                'billing_address',
                'shipping_address',
                'city',
                'state',
                'postal_code',
                'country',
                'status'
            ]));
            $customer->company = $request->company;
            $customer->save();
        }

        return redirect()->route('frontend.my-account.edit')->with('success', 'Cập nhật thông tin khách hàng thành công!');
    }

    // ✅ Cập nhật mật khẩu
    public function updatePassword(Request $request)
    {
        // ✅ Validate với bag riêng để không lẫn lỗi
        $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'current_password.required' => 'Vui lòng nhập mật khẩu hiện tại.',
            'current_password.current_password' => 'Mật khẩu hiện tại không đúng.',
            'password.required' => 'Vui lòng nhập mật khẩu mới.',
            'password.confirmed' => 'Xác nhận mật khẩu không trùng khớp.',
        ]);

        $user = Auth::user();
        if (!$user) {
            abort(403);
        }
        /** @var \App\Models\User $user */

        $user->password = Hash::make($request->password);
        $user->save();

        // ✅ Đặt session flash để khi redirect, tab "password" vẫn mở
        session()->flash('activeTab', 'password');

        return redirect()
            ->route('frontend.my-account.edit')
            ->with('success', 'Cập nhật mật khẩu thành công!');
    }
}
