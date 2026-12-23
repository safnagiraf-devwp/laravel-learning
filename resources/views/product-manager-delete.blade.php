@extends('layouts.app')

@section('content')

<h1>Delete Product</h1>

<p>Are you sure you want to delete Product ID: {{ $product->id }}?</p>

<form action="{{ route('product-manager.destroy', $product->id) }}" method="POST">

    @csrf

    @method('DELETE')

    <button type="submit">Delete Product</button>

</form>

@endsection