@extends('layouts.app')

@section('content')

<h1>Add New Product</h1>

<form action="{{ route('product-manager.store') }}" method="POST">

    @csrf

    <div>
        <label>Product Name</label>
        <input type="text" name="name" required>
    </div>

    <div>
        <label>Product Price</label>
        <input type="number" name="price" required>
    </div>

    <button type="submit">Save Product</button>

</form>

@endsection