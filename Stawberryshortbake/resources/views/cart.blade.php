<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Cart - Strawberryshortbake</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }

        h1, h2 {
            color: #333;
        }

        .flash {
            margin-bottom: 15px;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }

        .cart-info {
            margin-bottom: 15px;
            font-size: 14px;
            color: #555;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        th, td {
            padding: 10px 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background-color: #f4f4f4;
        }

        tr:last-child td {
            border-bottom: none;
        }

        .qty {
            text-align: center;
        }

        .price, .subtotal, .total-value {
            text-align: right;
        }

        .total-row td {
            font-weight: bold;
            background-color: #fafafa;
        }



        .empty-cart {
            margin-top: 20px;
            font-style: italic;
        }

        .back-links {
            margin-top: 20px;
        }

        .back-links a {
            margin-right: 10px;
            text-decoration: none;
            color: #3498db;
        }

        .checkout{
            margin-top: 20px;
        }

        .checkout a {
            margin-right: 30px;
            text-decoration: none;
           // color: #3498db;
        }

        .back-links a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
@include('navbar')

<h1>Your Cart</h1>

{{-- Flash messages --}}
<div class="flash">
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif
</div>

{{-- Cart metadata --}}
@if (isset($cart))
    <div class="cart-info">
        <div><strong>Cart ID:</strong> {{ $cart->cart_id }}</div>
        <div><strong>Customer:</strong> {{ $cart->customer_email }}</div>
    </div>
@endif

@if (!empty($items) && count($items) > 0)
    <table>
        <thead>
        <tr>
            <th>Product</th>
            <th class="qty">Qty</th>
            <th class="price">Price</th>
            <th class="subtotal">Subtotal</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($items as $item)
            @php
                $price = $item->product_price ?? 0;
                $qty = $item->qty ?? 0;
                $subtotal = $price * $qty;
            @endphp
            <tr>
                <td>{{ $item->product_name }}</td>

                {{-- Update quantity form --}}
                <td class="qty">
                    <form action="{{ route('cart.updateItem') }}" method="POST" style="display:flex; gap:4px; justify-content:center; align-items:center;">
                        @csrf
                        <input type="hidden" name="cart_id" value="{{ $item->cart_id }}">
                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                        <input type="number" name="qty" value="{{ $qty }}" min="0" style="width:60px; text-align:center;">
                        <button type="submit" style="padding:4px 8px; font-size:12px;">Update</button>
                    </form>
                </td>

                <td class="price">${{ number_format($price, 2) }}</td>
                <td class="subtotal">${{ number_format($subtotal, 2) }}</td>

                {{-- Remove item form --}}
                <td>
                    <form action="{{ route('cart.removeItem') }}" method="POST">
                        @csrf
                        <input type="hidden" name="cart_id" value="{{ $item->cart_id }}">
                        <input type="hidden" name="product_id" value="{{ $item->product_id }}">
                        <button type="submit" style="padding:4px 8px; font-size:12px; background-color:#e67e9a; color:white; border:none; border-radius:4px; cursor:pointer;">
                            Remove
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach

        <tr class="total-row">
            <td colspan="4" class="total-label">Total</td>
            <td class="total-value">
                ${{ isset($total) ? number_format($total, 2) : number_format($cart->total ?? 0, 2) }}
            </td>

        </tr>
        </tbody>

    </table>
@else
    <p class="empty-cart">Your cart is currently empty.</p>
@endif

<div class="checkout">
    <form action="{{ route('checkout.start') }}" method="POST">
    @csrf
    <button type="submit" style="padding:8px 16px; font-size:18px; background-color:#e67e9a; color:white; border:none; border-radius:4px; cursor:pointer;">
        CHECKOUT
    </button>
    </form>
</div>

<div class="back-links">
    <a href="{{ url('/productpage') }}">← Continue Shopping</a>
    <a href="{{ url('/') }}">Back to Home</a>
</div>
</body>
</html>
