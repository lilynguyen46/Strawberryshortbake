<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer Management</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 40px; }
        table { border-collapse: collapse; width: 100%; margin-top: 20px; }
        th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
        th { background-color: #f4f4f4; }
        h1 { color: #333; }
        form { margin-top: 20px; }
        input[type=text], input[type=email] {
            padding: 6px; margin: 4px 0; width: 250px;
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
        button:hover { background-color: #d75e82; }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>

@include('navbar')

{{-- Add new customer --}}

<h1>Customers</h1>


<h2>Add New Customer</h2>
<form action="{{ url('/customer/add') }}" method="POST">
    @csrf
    <label>Email:</label><br>
    <input type="email" name="email" required><br>
    <label>First Name:</label><br>
    <input type="text" name="first_name" required><br>
    <label>Last Name:</label><br>
    <input type="text" name="last_name" required><br><br>
    <button type="submit">Add Customer</button>
</form>



{{-- Flash messages --}}
@if (session('success'))
    <p class="success">{{ session('success') }}</p>
@endif

@if (session('error'))
    <p class="error">{{ session('error') }}</p>
@endif

{{-- Table of customers --}}
<h2>All Customers</h2>
@if (!empty($rs))
    <table>
        <thead>
        <tr>
            <th>Email</th>
            <th>First Name</th>
            <th>Last Name</th>
            <th>Edit</th>
        </tr>
        </thead>
        <tbody>
        @foreach ($rs as $c)
            <tr>
                <td>{{ $c->email }}</td>
                <td>{{ $c->first_name }}</td>
                <td>{{ $c->last_name }}</td>
                <td>
                    {{-- Inline edit form --}}
                    <form action="{{ url('/customer/update') }}" method="POST" style="display:inline;">
                        @csrf
                        <input type="hidden" name="email" value="{{ $c->email }}">
                        <input type="text" name="first_name" value="{{ $c->first_name }}" required>
                        <input type="text" name="last_name" value="{{ $c->last_name }}" required>
                        <button type="submit">Update</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <p>No customers found.</p>
@endif


</body>
</html>
