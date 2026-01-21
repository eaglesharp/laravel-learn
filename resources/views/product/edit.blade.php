@extends('layout')

@section('content')


<form action="{{ route('updateform') }}"  method="POST">
    @csrf
    <label>Name:</label><br>
    <input type="text" name="name" value="{{ $data->name }}">
    <input type="text" name="id" value="{{ $data->id }}" style="display:none">
    <br>
    <br>
    <label>Price:</label><br>
    <input type="number" name="price" value="{{ $data->price }}">
    <br>
    <br>
    <label>Description:</label><br>
    <textarea name="description" >{{ $data->description }}</textarea>
    <br>
    <br>
    <button>Save</button>
</form>



@endsection

