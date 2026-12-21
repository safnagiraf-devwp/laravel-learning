@extends('layouts.app')
@section('content')
@include('partials.equipment-note', [
    'message' => 'Please check equipment availability before booking.'
])
@include('partials.equipment-note', [
    'message' => 'This equipment is recently serviced.'
])
    <h1>here are the list...</h1>
<ul>
    
    @forelse($equipment as $item)
         <x-equipment-card
    :name="$item['name']"
    :model="$item['model']"
    :manufacturer="$item['manufacturer']"
    :year="$item['year']"
    :price="$item['price']"
    :availability="$item['availability']"
>
<x-slot:note>{{ $item['note'] }}</x-slot:note>
</x-equipment-card>

    @empty
    <p>not found</p>
    @endforelse
</ul>

@endsection