<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;



use App\Models\customer;
use App\Models\product;
use App\Models\cart;
use App\Models\cart_item;
use App\Models\order;
use App\Models\payment_details;

class cartController extends Controller
{

    // List all carts
    public function index()
    {
        $rs = cart::list();

        // Pass carts to 'cart' view
        return view('cartpage', ['rs' => $rs]);
    }


    // Get a single cart by cart id
    public function get($cart_id)
    {
        $rs = customer::getById($cart_id);

        if (empty($rs)) {
            abort(404, 'Cart not found');
        }

        // get first record
        $cart = $rs[0];

        return view('cartpage', ['cart' => $cart]);
    }


    // Add product to cart
    public function add(Request $request)
    {
        $product_id = $request->input('product_id');
        $customer_email = $request->session()->get('customer_email');

        if (empty($customer_email)) {
            return back()->with('error', 'No customer selected. Set a customer email in the navbar first.');
        }

        // 1) Find existing cart for this customer (latest one)
        $sql = "SELECT * FROM cart
                WHERE customer_email = ?
                ORDER BY created_at DESC
                LIMIT 1";

        $rs = DB::select($sql, [$customer_email]);

        if (empty($rs)) {
            // 2) No cart yet → create one and get cart_id (PostgreSQL style)
            $insertSql = "INSERT INTO cart (customer_email, created_at, total)
                          VALUES (?, NOW(), 0)
                          RETURNING cart_id";

            $newCart = DB::select($insertSql, [$customer_email]);
            $cart_id = $newCart[0]->cart_id;
        } else {
            $cart_id = $rs[0]->cart_id;
        }

        // 3) Get product info (name + price)
        $product = DB::selectOne(
            "SELECT product_name, product_price FROM product WHERE product_id = ?",
            [$product_id]
        );

        if (!$product) {
            return back()->with('error', 'Product not found.');
        }

        // 4) Check if this product is already in the cart
        $item = DB::selectOne(
            "SELECT qty FROM cart_item WHERE cart_id = ? AND product_id = ?",
            [$cart_id, $product_id]
        );

        if ($item) {
            // Already in cart → increment qty
            DB::update(
                "UPDATE cart_item
                 SET qty = qty + 1
                 WHERE cart_id = ? AND product_id = ?",
                [$cart_id, $product_id]
            );
        } else {
            // Not in cart → insert new row with qty = 1
            DB::insert(
                "INSERT INTO cart_item (cart_id, product_id, product_name, qty)
                 VALUES (?, ?, ?, 1)",
                [$cart_id, $product_id, $product->product_name]
            );
        }

        // 5) Recalculate cart total = sum(qty * product_price)
        $totalRs = DB::select(
            "SELECT COALESCE(SUM(ci.qty * p.product_price), 0) AS total
             FROM cart_item ci
             JOIN product p ON ci.product_id = p.product_id
             WHERE ci.cart_id = ?",
            [$cart_id]
        );

        $total = $totalRs[0]->total ?? 0;

        DB::update(
            "UPDATE cart SET total = ? WHERE cart_id = ?",
            [$total, $cart_id]
        );

        return back()->with('success', 'Product added to cart!');
    }
    public function show(Request $request)
    {
       // For now, use a fixed customer email (change this to a real one in your DB)
       // $customer_email = $request->query('customer_email', 'test@example.com');

        $customer_email = $request->session()->get('customer_email');

        if (empty($customer_email)) {
            return redirect('/productpage')->with('error', 'No customer selected. Set a customer email in the navbar first.');
        }


        // Get latest cart for this customer
        $cartRs = DB::select(
            "SELECT * FROM cart
             WHERE customer_email = ?
             ORDER BY created_at DESC
             LIMIT 1",
                [$customer_email]
            );

            if (empty($cartRs)) {
                // No cart yet
                return view('cart', [
                    'cart' => null,
                    'items' => [],
                    'total' => 0,
                ]);
            }

            $cart = $cartRs[0];

            // Get items for this cart, joined with product for price
            $items = DB::select(
                "SELECT ci.cart_id,
                    ci.product_id,
                    ci.product_name,
                    ci.qty,
                    p.product_price
             FROM cart_item ci
             JOIN product p ON ci.product_id = p.product_id
             WHERE ci.cart_id = ?",
                [$cart->cart_id]
            );

            // Use cart.total if set, otherwise compute here
            $total = $cart->total;

            if ($total === null) {
                $sumRs = DB::select(
                    "SELECT COALESCE(SUM(ci.qty * p.product_price), 0) AS total
                 FROM cart_item ci
                 JOIN product p ON ci.product_id = p.product_id
                 WHERE ci.cart_id = ?",
                    [$cart->cart_id]
                );
                $total = $sumRs[0]->total ?? 0;
            }

            return view('cart', [
                'cart' => $cart,
                'items' => $items,
                'total' => $total,
            ]);
        }


    public function updateItem(Request $request)
    {
        $cart_id = $request->input('cart_id');
        $product_id = $request->input('product_id');
        $qty = (int) $request->input('qty');

        if (!$cart_id || !$product_id) {
            return back()->with('error', 'Invalid cart item.');
        }

        if ($qty <= 0) {
            // If qty is 0 or less, just remove the item
            DB::delete(
                "DELETE FROM cart_item WHERE cart_id = ? AND product_id = ?",
                [$cart_id, $product_id]
            );
        } else {
            // Update quantity
            DB::update(
                "UPDATE cart_item
             SET qty = ?
             WHERE cart_id = ? AND product_id = ?",
                [$qty, $cart_id, $product_id]
            );
        }

        // Recalculate cart total
        $totalRs = DB::select(
            "SELECT COALESCE(SUM(ci.qty * p.product_price), 0) AS total
         FROM cart_item ci
         JOIN product p ON ci.product_id = p.product_id
         WHERE ci.cart_id = ?",
            [$cart_id]
        );

        $total = $totalRs[0]->total ?? 0;

        DB::update(
            "UPDATE cart SET total = ? WHERE cart_id = ?",
            [$total, $cart_id]
        );

        return back()->with('success', 'Cart updated.');
    }

    public function removeItem(Request $request)
    {
        $cart_id = $request->input('cart_id');
        $product_id = $request->input('product_id');

        if (!$cart_id || !$product_id) {
            return back()->with('error', 'Invalid cart item.');
        }

        // Delete the row from cart_item
        DB::delete(
            "DELETE FROM cart_item WHERE cart_id = ? AND product_id = ?",
            [$cart_id, $product_id]
        );

        // Recalculate cart total
        $totalRs = DB::select(
            "SELECT COALESCE(SUM(ci.qty * p.product_price), 0) AS total
         FROM cart_item ci
         JOIN product p ON ci.product_id = p.product_id
         WHERE ci.cart_id = ?",
            [$cart_id]
        );

        $total = $totalRs[0]->total ?? 0;

        DB::update(
            "UPDATE cart SET total = ? WHERE cart_id = ?",
            [$total, $cart_id]
        );

        return back()->with('success', 'Item removed from cart.');
    }

}


