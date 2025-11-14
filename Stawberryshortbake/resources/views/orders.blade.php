<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Orders - Strawberryshortbake</title>
    <style>
        body { font-family: Arial, sans-serif; margin:40px; background:#f9f9f9; }
        h1 { color:#333; }
        table { width:100%; border-collapse:collapse; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 4px rgba(0,0,0,0.05); }
        th, td { padding:10px 12px; border-bottom:1px solid #eee; text-align:left; }
        th { background:#f4f4f4; }
        a.button { padding:6px 10px; background:#e67e9a; color:#fff; text-decoration:none; border-radius:4px; }
        .meta { margin:10px 0 20px; color:#555; }
    </style>
</head>
<body>
@include('navbar')

<h1>Your Orders</h1>
<div class="meta">Customer: <strong>{{ $customer_email }}</strong></div>

@if(!empty($orders))
    <table>
        <thead>
        <tr>
            <th>Order #</th>
            <th>Date</th>
            <th>Total</th>
            <th></th>
        </tr>
        </thead>
        <tbody>
        @foreach ($orders as $o)
            <tr>
                <td>{{ $o->order_id }}</td>
                <td>{{ $o->created_at }}</td>
                <td>${{ number_format($o->total ?? 0, 2) }}</td>
                <td><a class="button" href="{{ route('orders.show', $o->order_id) }}">View</a></td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <p>You have no orders yet.</p>
@endif
</body>
</html>
