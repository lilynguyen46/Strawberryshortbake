<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\order;

class orderController extends Controller
{
    // Show all orders for session customer
    public function index(Request $request)
    {
        $customer_email = $request->session()->get('customer_email');
        if (empty($customer_email)) {
            return redirect('/productpage')->with('error', 'Set a customer email in the navbar first.');
        }

        $orders = order::listByCustomer($customer_email);
        return view('orders', ['orders' => $orders, 'customer_email' => $customer_email]);
    }

    // Show one order summary
    public function show($order_id)
    {
        $rs = order::getById($order_id);
        if (empty($rs)) {
            abort(404, 'Order not found');
        }
        $order = $rs[0];

        $items = order::items($order_id);

        return view('order_show', [
            'order' => $order,
            'items' => $items
        ]);
    }
}
