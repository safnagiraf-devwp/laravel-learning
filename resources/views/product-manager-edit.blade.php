@extends('layouts.app')
@section('content')
<h1>Edit Product</h1>
<form action="{{ route('product-manager.update', $product->id) }}" method="POST">

    @csrf
    @method('PUT')

    <label>Product Name:</label>
    <input type="text" name="name" value="{{ $product->name }}">

    <br><br>

    <label>Product Price:</label>
    <input type="number" name="price" value="{{ $product->price }}">

    <br><br>

    <button type="submit">Update Product</button>

</form>
@endsection