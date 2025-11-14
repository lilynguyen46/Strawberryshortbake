<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\customer;
use App\Models\product;
use App\Models\cart;
use App\Models\cart_item;
use App\Models\order;
use App\Models\payment_details;

class customerController extends Controller
{
    // List all customers
    public function index()
    {
        $rs = customer::list();

        // Pass customers to 'home' view
        return view('customer', ['rs' => $rs]);
    }

    // Get a single customer by email
    public function get($email)
    {
        $rs = customer::getByEmail($email);

        if (empty($rs)) {
            abort(404, 'Customer not found');
        }

        // get first record (since emails are unique)
        $customer = $rs[0];

        return view('customer', ['customer' => $customer]);
    }

    // Add a new customer
    public function add(Request $request)
    {
        $email = $request->input('email');
        $first_name = $request->input('first_name');
        $last_name = $request->input('last_name');

        $ok = customer::add($email, $first_name, $last_name);

        if ($ok) {
            return redirect()->route('customers.index')->with('success', 'Customer added successfully!');
        } else {
            return redirect()->route('customers.index')->with('error', ' ');
        }
    }

    // Update existing customer info
    public function update(Request $request)
    {
        $email = $request->input('email');
        $first_name = $request->input('first_name');
        $last_name = $request->input('last_name');

        $ok = customer::update($email, $first_name, $last_name);

        if ($ok) {
            return redirect()->route('customers.index')->with('success', 'Customer updated successfully!');
        } else {
            return redirect()->route('customers.index')->with('error', 'Failed to update customer.');
        }
    }
}

