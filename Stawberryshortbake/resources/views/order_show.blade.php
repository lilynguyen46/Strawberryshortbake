<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order #{{ $order->order_id }} - Strawberryshortbake</title>
    <style>
        body { font-family: Arial, sans-serif; margin:40px; background:#f9f9f9; }
        .container { background:#fff; padding:20px; max-width:800px; margin:0 auto; border-radius:8px; box-shadow:0 2px 6px rgba(0,0,0,0.06); }
        h1 { margin-bottom:10px; }
        .meta { color:#555; font-size:14px; margin-bottom:15px; }
        table { width:100%; border-collapse:collapse; margin-top:10px; }
        th, td { padding:10px 12px; border-bottom:1px solid #eee; text-align:left; }
        th { background:#f4f4f4; }
        .right { text-align:right; }
        .total { font-weight:bold; background:#fafafa; }
        .links { margin-top:15px; }
        .links a { color:#3498db; text-decoration:none; margin-right:10px; }
    </style>
</head>
<body>
@include('navbar')

<div class="container">
    <h1>Order #{{ $order->order_id }}</h1>
    <div class="meta">
        <div><strong>Customer:</strong> {{ $order->customer_email }}</div>
        <div><strong>Date:</strong> {{ $order->created_at }}</div>
        <div><strong>Total:</strong> ${{ number_format($order->total ?? 0, 2) }}</div>
    </div>

    @if(!empty($items))
        <table>
            <thead>
            <tr>
                <th>Product</th>
                <th class="right">Qty</th>
                <th class="right">Price</th>
                <th class="right">Subtotal</th>
            </tr>
            </thead>
            <tbody>
            @php $sum = 0; @endphp
            @foreach ($items as $it)
                @php
                    $price = $it->price_at_purchase ?? 0;
                    $sub = $price * ($it->qty ?? 0);
                    $sum += $sub;
                @endphp
                <tr>
                    <td>{{ $it->product_name }}</td>
                    <td class="right">{{ $it->qty }}</td>
                    <td class="right">${{ number_format($price, 2) }}</td>
                    <td class="right">${{ number_format($sub, 2) }}</td>
                </tr>
            @endforeach
            <tr class="total">
                <td colspan="3" class="right">Total</td>
                <td class="right">${{ number_format($sum, 2) }}</td>
            </tr>
            </tbody>
        </table>
    @else
        <p>No items for this order.</p>
    @endif

    <div class="links">
        <a href="{{ route('orders.index') }}">← Back to Orders</a>
        <a href="{{ url('/productpage') }}">Continue Shopping</a>
    </div>
</div>
</body>
</html>
