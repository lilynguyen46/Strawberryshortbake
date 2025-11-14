<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment - Strawberryshortbake</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background: #f9f9f9; }
        .container {
            background: #fff; padding: 20px; max-width: 520px; margin: 0 auto;
            border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.06);
        }
        h1 { margin-bottom: 10px; }
        .meta { color: #555; font-size: 14px; margin-bottom: 15px; }
        label { display:block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="email"] {
            width: 100%; padding: 8px; border:1px solid #ccc; border-radius:4px; margin-top: 4px;
        }
        .row { display:flex; gap:10px; }
        .row > div { flex:1; }
        button {
            margin-top: 16px; padding: 10px 14px; background:#e67e9a; color:#fff;
            border:none; border-radius:6px; cursor:pointer;
        }
        .links { margin-top: 15px; }
        .links a { color:#3498db; text-decoration:none; margin-right: 10px; }
        .links a:hover { text-decoration:underline; }
        .flash { margin-bottom: 10px; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
@include('navbar')

<div class="container">
    <h1>Checkout</h1>
    <div class="meta">
        <div><strong>Order #:</strong> {{ $order->order_id }}</div>
        <div><strong>Customer:</strong> {{ $order->customer_email }}</div>
        <div><strong>Total:</strong> ${{ number_format($order->total, 2) }}</div>
    </div>

    <div class="flash">
        @if (session('success')) <p class="success">{{ session('success') }}</p> @endif
        @if (session('error')) <p class="error">{{ session('error') }}</p> @endif
    </div>

    <form action="{{ route('payment.create') }}" method="POST">
        @csrf
        <input type="hidden" name="order_id" value="{{ $order->order_id }}">
        <input type="hidden" name="customer_email" value="{{ $order->customer_email }}">
        <input type="hidden" name="total" value="{{ $order->total }}">

        <div class="row">
            <div>
                <label>First Name</label>
                <input type="text" name="first_name" required>
            </div>
            <div>
                <label>Last Name</label>
                <input type="text" name="last_name" required>
            </div>
        </div>

        <label>Card Number</label>
        <input type="text" name="card_number" placeholder="1234 5678 9012 3456" required>

        <label>Billing Address</label>
        <input type="text" name="address" required>

        <button type="submit">Pay ${{ number_format($order->total, 2) }}</button>
    </form>

    <div class="links">
        <a href="{{ url('/cart') }}">← Back to Cart</a>
        <a href="{{ url('/productpage') }}">Continue Shopping</a>
    </div>
</div>
</body>
</html>
