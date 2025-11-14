<?php

namespace App\Models;
use Illuminate\Support\Facades\DB;

class customer
{

    // List all customers
    public static function list()
    {
        $sql = "SELECT *
        FROM customer";

        try {
            $rs = \DB::select($sql);
        }  catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }

    // Get customer by email
    public static function getByEmail($email)
    {
        $params = [
            $email
        ];

        $sql = "SELECT * FROM customer WHERE email = ?";

        try {
            $rs = \DB::select($sql, $params);
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = [];
        }
        return $rs;
    }

    // Add a new customer
    public static function add($email, $first_name, $last_name)
    {
        $params = [
            $email,
            $first_name,
            $last_name
        ];

        $sql = "INSERT INTO customer (email, first_name, last_name)
        VALUES (?, ?, ?)";

        try {
            \DB::insert($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            // 👇 TEMP: show the actual error
            dd($e->getMessage());
            $rs = false;
        }
    }

    // Update customer information
    public static function update($email, $first_name, $last_name)
    {
        $params = [
            $first_name,
            $last_name,
            $email
        ];

        $sql = "UPDATE customer
        SET first_name = ?,
            last_name = ?
        WHERE email = ?";

        try {
            \DB::update($sql, $params);
            $rs = true;
        } catch (\Illuminate\Database\QueryException $e) {
            $rs = false;
        }
        return $rs;



    }
}
