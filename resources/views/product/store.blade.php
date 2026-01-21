@extends('layout')

@section('content')


<form action="{{ route('storeform') }}"  method="POST">
    @csrf
    <label>Name:</label><br>
    <input type="text" name="name">
    <br>
    <br>
    <label>Price:</label><br>
    <input type="number" name="price">
    <br>
    <br>
    <label>Description:</label><br>
    <textarea name="description"></textarea>
    <br>
    <br>
    <button>Save</button>
</form>

<h1>Bulk Create</h1>


<form action="/import-products" method="POST" enctype="multipart/form-data">
    @csrf
    <input type="file" name="csv_file" required>
    <button type="submit">Import CSV</button>
</form>


@endsection

