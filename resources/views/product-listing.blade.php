@extends('layouts.app')
@section('content')
<h1>Here are the products</h1>
<h1>Here are the products</h1>
<ul>
@forelse($products as $item)
<li>
    <x-product-card
            :name="$item['name']"
            :price="$item['price']"
/>
</li>
@empty
    <p>not found</p>
    @endforelse
@endsection