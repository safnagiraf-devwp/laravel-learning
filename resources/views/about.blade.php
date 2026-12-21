@extends('layouts.app')
@section('content')
    <h1>Welcome, {{ $name }}!</h1>

    @if($role == 'Admin')

        <h2>Welcome Admin!</h2>

    @elseif($role == 'Developer')

        <h2>Welcome Developer!</h2>

    @else

        <h2>Welcome User!</h2>

    @endif

@endsection