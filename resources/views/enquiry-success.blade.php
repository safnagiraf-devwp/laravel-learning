@extends('layouts.app')

@section('content')

    <h1>Thank You!</h1>

    @if (session('success'))

    <div style="background: #d4edda; color: #155724; padding: 15px; margin: 10px 0;">
        {{ session('success') }}
    </div>

@endif

@endsection