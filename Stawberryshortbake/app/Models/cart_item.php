<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

class cart_item
{
    // List all cart items from a specific cart id
    public static function listByCartId($cart_id)
    {
        $params = [
            $cart_id
        ];

        $sql = "SELECT * FROM cart_item WHERE cart_item = ?";

        try {
            $rs = \DB::select($sql, $params);
        }  catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;

    }

    // Add a new cart item to specific cart id
    public static function addCartItem($cart_id, $product_id, $product_name, $qty)
    {
        $params = [$cart_id, $product_id, $product_name, $qty];

        $sql = "INSERT INTO cart_item (cart_id, product_id, product_name, qty)
                VALUES(?, ?, ?)";

        try {
            \DB::insert($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;
    }

    // NO CART_ITEM_ID
    // Remove cart item
    public static function removeCartItem($cart_id, $product_id, $product_name, $qty)
    {
        $params = [$cart_id, $product_id, $product_name, $qty];

        $sql = "DELETE FROM cart_item WHERE cart_id = ? AND product_id = ?";

        try {
            \DB::delete($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;
    }

    // Update item (qty)
    public static function updateCartItem($cart_id, $product_id, $qty)
    {
        $params = [$cart_id, $product_id, $qty];

        $sql = "UPDATE cart_item SET qty = ? WHERE cart_id = ? AND product_id = ?";

        try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;

    }
}
