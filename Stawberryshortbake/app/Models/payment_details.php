<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

class payment_details
{
    // List all payment details
    public static function list()
    {
        $sql = "SELECT * FROM payment_details";
        try {
            $rs = \DB::select($sql);
        }  catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }

    // Get by order_id
    public static function getByOrderId($order_id)
    {
        $sql = "SELECT * FROM payment_details WHERE order_id = ?";
        try {
            $rs = \DB::select($sql, [$order_id]);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }


    // Create a payment row
    public static function add($order_id, $customer_email, $first_name, $last_name, $card_number, $total, $address)
    {
        $params = [
            $order_id,
            $customer_email,
            $first_name,
            $last_name,
            $card_number,
            $total,
            $address
        ];

        // PostgreSQL: RETURNING payment_id if you want it
        $sql = "INSERT INTO payment_details
                (order_id, customer_email, first_name, last_name, card_number, total, address, date_paid)
                VALUES (?, ?, ?, ?, ?, ?, ?, NOW())";

        try {
            \DB::insert($sql, $params);
            return true;
        } catch (\Illuminate\Database\QueryException $e) {
            return false;
        }
    }




}
