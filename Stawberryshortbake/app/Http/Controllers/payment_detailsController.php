<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\customer;
use App\Models\cart;
use App\Models\cart_item;
use App\Models\order;
use App\Models\payment_details;


class payment_detailsController extends Controller
{
    public function index() {
        // List all payments
        $rs = payment_details::list();

        // Pass payment details to 'payment' view
        return view('payment', ['rs' => $rs]);
    }

    // Get single payment details from payment_id
    public function get($payment_id) {

        $rs = payment_details::getById($payment_id);

        if (empty($rs)) {
            abort(404, 'Payment not found');
        }

        // get first record
        $payment_details = $rs[0];

        return view('payment_details', ['payment_details' => $payment_details]);
    }


    // Show payment form for specific order
    public function showForm($order_id)
    {
        // Fetch order summary so we can display total & email
        $order = DB::selectOne(
            "SELECT o.order_id, o.customer_email, o.total, o.created_at
             FROM \"order\" o
             WHERE o.order_id = ?",
            [$order_id]
        );

        if (!$order) {
            abort(404, 'Order not found');
        }

        return view('payment_form', ['order' => $order]);
    }



    // Create a payment row
    public function create(Request $request)
    {
        $order_id = $request->input('order_id');
        $customer_email = $request->input('customer_email');
        $first_name = $request->input('first_name');
        $last_name = $request->input('last_name');
        $card_number = $request->input('card_number');
        $total = $request->input('total');
        $address = $request->input('address');

        $ok = payment_details::add($order_id, $customer_email, $first_name, $last_name, $card_number, $total, $address);

        if (!$ok) {
            return back()->with('error', 'Failed to make payment.');
        }

        // Clear cart and make new one
        // Find the cart used for this order
        $cart = \DB::selectOne(
            'SELECT o.cart_id
         FROM "order" o
         WHERE o.order_id = ?',
            [$order_id]
        );

        if ($cart && $cart->cart_id) {
            // Delete items
            \DB::delete('DELETE FROM cart_item WHERE cart_id = ?', [$cart->cart_id]);
            // Zero the cart total
            \DB::update('UPDATE cart SET total = 0 WHERE cart_id = ?', [$cart->cart_id]);
        }

        // Create a new empty cart for the same customer (renew)
        \DB::select(
            'INSERT INTO cart (customer_email, created_at, total)
         VALUES (?, NOW(), 0)
         RETURNING cart_id',
            [$customer_email]
        );

        // Go to order summary page
        return redirect()->route('orders.show', ['order_id' => $order_id])
            ->with('success', 'Payment successful! Order placed.');

    }

}
