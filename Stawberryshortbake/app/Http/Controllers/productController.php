<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;
use App\Models\customer;
use App\Models\cart;
use App\Models\cart_item;
use App\Models\order;
use App\Models\payment_details;

class productController extends Controller
{
    // List all products
    public function index()
    {
        $rs = product::list();


        return view('home', ['rs' => $rs]);
    }

    //  Storefront grid page: list all products in a grid
    public function grid()
    {
        $rs = product::list();
        return view('product_grid', ['rs' => $rs]);
    }

    // Product details page
    public function details($product_id)
    {
        $rs = product::getById($product_id);

        if (empty($rs)) {
            abort(404, 'Product not found');
        }

        $product = $rs[0];

        return view('product_details', ['product' => $product]);
    }


    // Get a single product by product id
    public function get($product_id)
    {
        $rs = product::getById($product_id);

        if (empty($rs)) {
            abort(404, 'Product not found');
        }

        // get first record
        $product = $rs[0];

        return view('home', ['product' => $product]);
    }

    // Add a new product
    public function add(Request $request)
    {
        $product_name = $request->input('product_name');
        $product_details = $request->input('product_details');
        $product_price = $request->input('product_price');
        $image_url = $request->input('image_url');

        $ok = product::add($product_name, $product_details, $product_price, $image_url);

        if ($ok) {
            return redirect()->back()->with('success', 'Product added successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to add product.');
        }
    }

    // Update existing product info
    public function update(Request $request)
    {
        $product_id = $request->input('product_id');
        $product_name = $request->input('product_name');
        $product_details = $request->input('product_details');
        $product_price = $request->input('product_price');
        $image_url = $request->input('image_url');

        $ok = product::update($product_id,$product_name, $product_details, $product_price, $image_url);

        if ($ok) {
            return redirect()->back()->with('success', 'Product updated successfully!');
        } else {
            return redirect()->back()->with('error', 'Failed to update product.');
        }
    }



}
