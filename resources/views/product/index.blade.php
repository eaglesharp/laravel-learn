<!-- resources/views/products/index.blade.php -->

<!DOCTYPE html>
<html>
<head>
    <title>CSV Import Export</title>
</head>
<body>

<h2>CSV Import & Export</h2>

{{-- Success message --}}
@if(session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<hr>

<h3>Import Products (CSV)</h3>

<form action="/import-products" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="csv_file" required>
    <button type="submit">Import CSV</button>
</form>

<hr>

<h3>Export Products</h3>
<a href="/export-products">
    <button>Download CSV</button>
</a>

<hr>

<h3>Product List</h3>

<table border="1" cellpadding="5">
    <tr>
        <th>Name</th>
        <th>Price</th>
    </tr>

    @foreach($products as $product)
        <tr>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>
