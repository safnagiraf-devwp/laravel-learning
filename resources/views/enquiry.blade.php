@extends('layouts.app')

@section('content')

    <h1>Equipment Enquiry</h1>
    @if ($errors->any())

    <div style="background: #f8d7da; padding: 10px;">

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>

    </div>

@endif

    <form method="POST" action="/enquiry">
        @csrf

        <label>Name:</label>
        <input type="text" name="name" value="{{ old('name') }}">

        <br><br>

        <label>Email:</label>
        <input type="S" name="email" value="{{ old('email') }}">

        <br><br>

        <label>Equipment Required:</label>
        <input type="text" name="equipment" value="{{ old('equipment') }}">

        <br><br>

        <label>Message:</label>
        <textarea name="message" value="{{ old('message') }}"></textarea>

        <br><br>

        <button type="submit">Submit Enquiry</button>

    </form>

@endsection