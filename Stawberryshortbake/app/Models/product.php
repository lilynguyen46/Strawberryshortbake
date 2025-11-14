<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

class product
{
    // List all product
    public static function list()
    {
        $sql = "SELECT *
        FROM product";

        try {
            $rs = \DB::select($sql);
        }  catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }

    // Get product by id
    public static function getById($product_id)
    {
        $params = [
            $product_id
        ];

        $sql = "SELECT *
        FROM product
        WHERE product_id = ?";

        try {
            $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }

    // Add a new product
    public static function add($product_name, $product_details, $product_price, $image_url)
    {
        $params = [
            $product_name,
            $product_details,
            $product_price,
            $image_url
        ];

        $sql = "INSERT INTO product (product_name, product_details, product_price, image_url)
        VALUES (?, ?, ?, ?)";

        try {
            \DB::insert($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;
    }

    // Update product information
    public static function update($product_id, $product_name, $product_details, $product_price, $image_url)
    {
        $params = [
            $product_name,
            $product_details,
            $product_price,
            $image_url,
            $product_id
        ];

        $sql = "UPDATE product
        SET product_name = ?,
            product_details = ?,
            product_price = ?,
            image_url = ?
        WHERE product_id = ?";

        try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;

    }


}
