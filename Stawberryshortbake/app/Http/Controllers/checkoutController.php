<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class checkoutController extends Controller
{
    public function start(Request $request)
    {
        // Get current customer from session
        $customer_email = $request->session()->get('customer_email');
        if (empty($customer_email)) {
            return redirect('/productpage')->with('error', 'No customer selected. Set a customer email in the navbar first.');
        }

        // Find the latest cart for customer
        $cart = DB::selectOne(
            "SELECT * FROM cart
             WHERE customer_email = ?
             ORDER BY created_at DESC
             LIMIT 1",
            [$customer_email]
        );

        if (!$cart) {
            return back()->with('error', 'No cart found.');
        }

        // Fetch items in cart and total
        $items = DB::select(
            "SELECT ci.product_id, ci.product_name, ci.qty, p.product_price
             FROM cart_item ci
             JOIN product p ON ci.product_id = p.product_id
             WHERE ci.cart_id = ?",
            [$cart->cart_id]
        );

        if (empty($items)) {
            return back()->with('error', 'Your cart is empty.');
        }

        // Total
        $total = $cart->total;
        if ($total === null) {
            $sum = DB::selectOne(
                "SELECT COALESCE(SUM(ci.qty * p.product_price), 0) AS total
                 FROM cart_item ci
                 JOIN product p ON ci.product_id = p.product_id
                 WHERE ci.cart_id = ?",
                [$cart->cart_id]
            );
            $total = $sum->total ?? 0;
        }

        // Create order
        $orderRow = DB::select(
            "INSERT INTO \"order\" (customer_email, cart_id, created_at, total)
             VALUES (?, ?, NOW(), ?)
             RETURNING order_id",
            [$customer_email, $cart->cart_id, $total]
        );
        $order_id = $orderRow[0]->order_id;

        // Create order_item rows
        foreach ($items as $it) {
            DB::insert(
                "INSERT INTO order_item (order_id, product_id, product_name, qty, price_at_purchase)
                 VALUES (?, ?, ?, ?, ?)",
                [$order_id, $it->product_id, $it->product_name, $it->qty, $it->product_price]
            );
        }

        // Go to payment form for order
        return redirect()->route('payment.show', ['order_id' => $order_id]);
    }
}
