<?php


namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;


class CustomerController extends Controller
{
// add middleware in constructor if needed: e.g. ->middleware('auth','is_admin')
public function index(Request $request)
{
$q = $request->input('q');
$status = $request->input('status'); // locked, unlocked, all


$query = Customer::query();


if ($q) {
$query->where(function($sub) use($q) {
$sub->where('name','like','%'.$q.'%')
->orWhere('email','like','%'.$q.'%')
->orWhere('phone','like','%'.$q.'%');
});
}


if ($status === 'locked') {
$query->where('is_locked', true);
} elseif ($status === 'unlocked') {
$query->where('is_locked', false);
}


$customers = $query->orderBy('created_at','desc')->paginate(12)->withQueryString();


return view('admin.customers.index', compact('customers','q','status'));
}


public function show(Customer $customer)
{
$purchases = $customer->purchases()->orderBy('created_at','desc')->paginate(10);
return view('admin.customers.show', compact('customer','purchases'));
}


public function toggleLock(Request $request, Customer $customer)
{
$customer->is_locked = ! $customer->is_locked;
$customer->save();


return redirect()->back()->with('success', 'Cập nhật trạng thái tài khoản thành công.');
}


public function destroy(Customer $customer)
{
$customer->delete();
return redirect()->route('admin.customers.index')->with('success','Khách hàng đã được xóa.');
}
}