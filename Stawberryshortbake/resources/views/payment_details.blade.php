<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Payment Details - Strawberryshortbake</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 40px;
            background-color: #f9f9f9;
        }
        .container {
            max-width: 600px;
            margin: auto;
            background: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        h1 {
            margin-bottom: 20px;
            color: #e67e9a;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        .back {
            margin-top: 20px;
        }
        .back a {
            text-decoration: none;
            color: #3498db;
        }
    </style>
</head>
<body>
@include('navbar')

<div class="container">
    <h1>Payment Details</h1>

    @if(isset($payment_details))
        <table>
            <tr><th>Payment ID</th><td>{{ $payment_details->payment_id }}</td></tr>
            <tr><th>Order ID</th><td>{{ $payment_details->order_id }}</td></tr>
            <tr><th>Customer Email</th><td>{{ $payment_details->customer_email }}</td></tr>
            <tr><th>Name</th><td>{{ $payment_details->first_name }} {{ $payment_details->last_name }}</td></tr>
            <tr><th>Card Number</th><td>{{ $payment_details->card_number }}</td></tr>
            <tr><th>Total</th><td>${{ number_format($payment_details->total, 2) }}</td></tr>
            <tr><th>Address</th><td>{{ $payment_details->address }}</td></tr>
            <tr><th>Date Paid</th><td>{{ $payment_details->date_paid }}</td></tr>
        </table>
    @else
        <p>No payment details available.</p>
    @endif

    <div class="back">
        <a href="{{ url('/productpage') }}">← Back to Shop</a>
    </div>
</div>
</body>
</html>

