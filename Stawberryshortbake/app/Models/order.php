<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

class order
{
    // List all orders
    public static function listByCustomer($customer_email)
    {
        $sql = 'SELECT o.order_id, o.customer_email, o.total, o.created_at
                FROM "order" o
                WHERE o.customer_email = ?
                ORDER BY o.created_at DESC';

        try {
            return \DB::select($sql, [$customer_email]);
        } catch (\Illuminate\Database\QueryException $e) {
            return [];
        }
    }

    // Get a single order by id
    public static function getById($order_id)
    {
        $sql = 'SELECT o.order_id, o.customer_email, o.total, o.created_at
                FROM "order" o
                WHERE o.order_id = ?';

        try {
            return \DB::select($sql, [$order_id]);
        } catch (\Illuminate\Database\QueryException $e) {
            return [];
        }
    }

    public static function add($customer_email, $cart_id, $total)
    {
        $sql = 'INSERT INTO "order" (customer_email, cart_id, created_at, total)
                VALUES (?, ?, NOW(), ?)';
        try {
            \DB::insert($sql, [$customer_email, $cart_id, $total]);
            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            return false;
        }
    }


    // Get order items with product info
    public static function items($order_id)
    {
        $sql = 'SELECT oi.order_id,
                       oi.product_id,
                       oi.product_name,
                       oi.qty,
                       oi.price_at_purchase
                FROM order_item oi
                WHERE oi.order_id = ?';
        try {
            return \DB::select($sql, [$order_id]);
        } catch (\Illuminate\Database\QueryException $e) {
            return [];
        }
    }




}
