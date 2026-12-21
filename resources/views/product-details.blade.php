@extends('layouts.app')
@section('content')
<h1>Product Detail</h1>
<h3>{{ $product['name'] }}</h3>
<p>Price: {{ $product['price'] }}</p>
@endsection