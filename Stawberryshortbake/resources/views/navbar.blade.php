<nav class="navbar">
    <div class="nav-container">
        <a href="{{ url('/') }}" class="brand">Strawberryshortbake</a>

        <ul class="nav-links">
            <li><a href="{{ url('/') }}">Home</a></li>
            <li><a href="{{ url('/productpage') }}">Shop</a></li>
            <li><a href="{{ url('/productAdmin') }}">Admin</a></li>
            <li><a href="{{ url('/customer') }}">Customers</a></li>
            <li><a href="{{ url('/cart') }}">Cart</a></li>
            <li><a href="{{ url('/orders') }}">Orders</a></li> {{-- NEW --}}

        </ul>

        {{-- Customer email form --}}
        <form action="{{ route('session.customer') }}" method="POST" class="customer-form">
            @csrf
            <input type="email"
                   name="customer_email"
                   placeholder="Customer email"
                   value="{{ session('customer_email') }}">
            <button type="submit">Use for Cart</button>
        </form>
    </div>
</nav>

<style>
    .navbar {
        background-color: #f8f8f8;
        border-bottom: 1px solid #ddd;
        padding: 10px 25px;
        display: flex;
        justify-content: center;
        align-items: center;
        font-family: Arial, sans-serif;
    }

    .nav-container {
        display: flex;
        align-items: center;
        width: 100%;
        max-width: 1200px;
    }

    .brand {
        font-size: 30px;
        font-weight: bold;
        color: #e67e9a;
        text-decoration: none;
        margin-right: 30px;
    }

    .nav-links {
        display: flex;
        list-style: none;
        margin: 0;
        padding: 0;
        gap: 20px;
    }

    .nav-links a {
        text-decoration: none;
        color: #333;
        font-weight: 500;
        transition: color 0.2s;
    }

    .nav-links a:hover {
        color: #e67e9a;
    }

    .customer-form {
        display: flex;
        align-items: center;
        margin-left: auto;
        gap: 8px;
    }

    .customer-form input[type="email"] {
        padding: 6px 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 13px;
        width: 180px;
        transition: border-color 0.2s;
    }

    .customer-form input[type="email"]:focus {
        outline: none;
        border-color: #e67e9a;
    }

    .customer-form button {
        background-color: #e67e9a;
        color: white;
        border: none;
        border-radius: 4px;
        padding: 6px 12px;
        font-size: 13px;
        cursor: pointer;
        transition: background-color 0.2s;
    }

    .customer-form button:hover {
        background-color: #d75e82;
    }
</style>
