<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Product Management</title>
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

        /* Grid layout */
        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
            margin-top: 20px;
            margin-bottom: 40px;
        }

        .product-card {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .product-card img {
            max-width: 100%;
            max-height: 150px;
            object-fit: cover;
            display: block;
            margin-bottom: 10px;
            border-radius: 4px;
        }

        .product-card h3 {
            margin: 5px 0;
        }

        .product-card p {
            margin: 4px 0;
        }

        .product-card form {
            margin-top: 10px;
        }

        input[type=text],
        input[type=number],
        input[type=url] {
            padding: 6px;
            margin: 4px 0;
            width: 100%;
            box-sizing: border-box;
        }

        button {
            padding: 6px 12px;
            margin-top: 5px;
            background-color: #e67e9a;
            color: white;
            border: none;
            border-radius: 3px;
            cursor: pointer;
        }

        button:hover {
            background-color: #d75e82;
        }

        .add-form {
            background: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            padding: 15px;
            max-width: 400px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        label {
            font-weight: bold;
        }
    </style>
</head>
<body>

@include('navbar')

<h1>Product Management</h1>

{{-- Flash messages --}}
<div class="flash">
    @if (session('success'))
        <p class="success">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p class="error">{{ session('error') }}</p>
    @endif
</div>

{{-- Grid of products --}}
<h2>All Products</h2>


@if (!empty($rs))
    <div class="products-grid">
        @foreach ($rs as $p)
            <div class="product-card">
                {{-- Image preview --}}
                @if (!empty($p->image_url))
                    <img src="{{ $p->image_url }}" alt="Product Image">
                @endif

                <h3>{{ $p->product_name }}</h3>
                <p><strong>ID:</strong> {{ $p->product_id }}</p>
                <p><strong>Details:</strong> {{ $p->product_details }}</p>
                <p><strong>Price:</strong> ${{ $p->product_price }}</p>

                {{-- Inline update form --}}
                <form action="{{ url('/product/update') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $p->product_id }}">

                    <label>Product Name:</label>
                    <input type="text" name="product_name" value="{{ $p->product_name }}" required>

                    <label>Product Details:</label>
                    <input type="text" name="product_details" value="{{ $p->product_details }}" required>

                    <label>Product Price:</label>
                    <input type="number" step="0.01" name="product_price" value="{{ $p->product_price }}" required>

                    <label>Image URL:</label>
                    <input type="url" name="image_url" value="{{ $p->image_url }}">

                    <button type="submit">Update</button>
                </form>
            </div>
        @endforeach
    </div>
@else
    <p>No products found.</p>
@endif

{{-- Add new product --}}
<h2>Add New Product</h2>
<div class="add-form">
    <form action="{{ url('/product/add') }}" method="POST">
        @csrf
        <label>Product Name:</label><br>
        <input type="text" name="product_name" required><br>

        <label>Product Details:</label><br>
        <input type="text" name="product_details" required><br>

        <label>Product Price:</label><br>
        <input type="number" step="0.01" name="product_price" required><br>

        <label>Image URL:</label><br>
        <input type="url" name="image_url"><br><br>

        <button type="submit">Add Product</button>
    </form>
</div>



</body>
</html>
