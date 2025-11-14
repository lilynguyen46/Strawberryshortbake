<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

class cart
{
    // List all carts
    public static function list()
    {
        $sql = "SELECT * 
        FROM carts";    

        try {
            $rs = \DB::select($sql);
        }  catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }


    // Get cart by cart id 
    public static function getById($cart_id)
    {
        $params = [
            $cart_id
        ];  

        $sql = "SELECT * 
        FROM carts  
        WHERE cart_id = ?"; 
        try {
            $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }       
        return $rs;
    }

    // Create new cart based on customer email
    public static function create($email)
    {
        $params = [
            $email
        ];

        $sql = "INSERT INTO carts (email)
        VALUES (?)";

        try {
            \DB::insert($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;
    }


    // Update cart by cart id
    public static function update($cart_id, $created_at, $total)
    {
        $params = [
            $cart_id,
            $created_at,
            $total      
        ];

        $sql = "UPDATE carts
        SET created_at = ?, total = ?
        WHERE cart_id = ?"; 

        try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;
    }











}