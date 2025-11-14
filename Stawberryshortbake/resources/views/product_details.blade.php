<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $product->product_name }} - Details</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        h1 { color: #333; }
        .container {
            background: #fff;
            border-radius: 8px;
            padding: 20px;
            max-width: 600px;
            margin: 0 auto;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        img {
            max-width: 100%;
            max-height: 250px;
            object-fit: cover;
            border-radius: 4px;
            margin-bottom: 15px;
        }
        .price {
            font-size: 20px;
            font-weight: bold;
            margin: 10px 0;
        }
        button {
            padding: 8px 16px;
            background-color: #e67e9a;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }
        button:hover {
            background-color: #d75e82;
        }
        .links {
            margin-bottom: 15px;
        }
        .links a {
            margin-right: 10px;
        }
    </style>
</head>
<body>

@include('navbar')

<div class="links">
    <a href="{{ route('products.grid') }}">← Back to Products</a>
</div>

<div class="container">
    @if (!empty($product->image_url))
        <img src="{{ $product->image_url }}" alt="Product image">
    @endif

    <h1>{{ $product->product_name }}</h1>

    <p><strong>Description:</strong> {{ $product->product_details }}</p>

    <p class="price">Price: ${{ $product->product_price }}</p>

    {{-- Add to cart --}}
    <form action="{{ route('cart.add') }}" method="POST">
        @csrf
        <input type="hidden" name="product_id" value="{{ $product->product_id }}">
        <button type="submit">Add to Cart</button>
    </form>
</div>
</body>
</html>
