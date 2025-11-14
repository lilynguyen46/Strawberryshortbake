<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Shop - Products</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; background-color: #f9f9f9; }
        h1 { color: #333; }
        .flash { margin-bottom: 15px; }
        .success { color: green; }
        .error { color: red; }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr); /* 👈 exactly 3 columns */
            gap: 25px; /* spacing between cards */
            margin-top: 20px
        }

        .card {
            background: #fff;
            border: 1px solid #fff;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            width: 100%;
            transition: transform 0.2s;
        }

        .card img {
            display: block;
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 6px;
            margin: 0 auto 10px;
        }

        .card h3 {
            margin: 8px 0 4px;
        }

        .price {
            font-weight: bold;
            margin: 4px 0 10px;
        }

        .buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        button, a.button-link {
            padding: 6px 12px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            font-size: 14px;
        }

        a.button-link {
            background-color: #e67e9a;
            color: white;
        }

        a.button-link:hover {
            background-color: #d75e82;
        }

        button {
            background-color: #e67e9a;
            color: white;
        }

        button:hover {
            background-color: #d75e82;
        }

        .top-links {
            margin-bottom: 15px;
        }

        .top-links a {
            margin-right: 10px;
        }
    </style>
</head>
<body>

@include('navbar')


<h1>Our Delicious Desserts!</h1>


{{-- Flash messages --}}
<div class="flash">
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif
</div>

@if (!empty($rs))
    <div class="products-grid">
        @foreach ($rs as $p)
            <div class="card">
                @if (!empty($p->image_url))
                    <img src="{{ $p->image_url }}" alt="Product image">
                @endif

                <h3>{{ $p->product_name }}</h3>
                <div class="price">${{ $p->product_price }}</div>

                <div class="buttons">
                    {{-- Details page button --}}
                    <a href="{{ route('products.details', $p->product_id) }}" class="button-link">
                        View Details
                    </a>

                    {{-- Add to cart button --}}
                    <form action="{{ route('cart.add') }}" method="POST">
                        @csrf
                        <input type="hidden" name="product_id" value="{{ $p->product_id }}">
                        <button type="submit">Add to Cart</button>
                    </form>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p>No products available.</p>
@endif

</body>
</html>
