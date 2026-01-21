@extends('layout')

<style>
table {
  font-family: arial, sans-serif;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 8px;
}

tr:nth-child(even) {
  background-color: #dddddd;
}
a:link, a:visited {
  background-color: #f44336;
  color: white;
  padding: 14px 25px;
  text-align: center;
  text-decoration: none;
  display: inline-block;
}

a:hover, a:active {
  background-color: red;
}

.edit{
     background-color: blue !important;
 
}
</style>

@section('content')

<h2>Products List</h2>
<!-- <a href="{{ url('form') }}">Create Product</a>

<a href="/export-products">
    Download CSV
</a> -->

<a href="/fetch-rss">
    Fetch Rss
</a>
<br>
<br>
<table>
  <tr>
    <th>Id</th>
    <th>Name</th>
    <th>Price</th>
    <th>Description</th>
    <th>Action</th>
  </tr>
  @foreach($datas as $data)
  <tr>
    <td></td>
    <td></td>
    <td></td>
    <td></td>
  

 <!-- <form action="{{ url('form-delete-new',$data->id) }}" method="POST" style="display: none;">
     @csrf
     @method('DELETE')
 </form> -->


</td>
  </tr>
  @endforeach

  
</table>



@endsection

