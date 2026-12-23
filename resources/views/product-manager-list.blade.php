@extends('layouts.app')

@section('content')

<h1>Product Manager</h1>

<a href="{{ route('product-manager.create') }}">Add New Product</a>

@if(session('success'))
    <p>{{ session('success') }}</p>
@endif

@forelse($products as $product)

    <div>
        <h3>{{ $product->name }}</h3>
        <p>Price: {{ $product->price }}</p>

        <a href="{{ route('product-manager.edit', $product->id) }}">
            Edit
        </a>

        <a href="{{ route('product-manager.show', $product->id) }}">
    Delete
</a>
    </div>

@empty
    <p>No products found.</p>
@endforelse

@endsection