@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Edit Item</h2>

    <form method="POST" action="/items/{{ $item->id }}">
        @csrf
        @method('PUT')

        <input type="text" name="name" value="{{ $item->name }}"><br><br>
        <input type="number" name="quantity" value="{{ $item->quantity }}"><br><br>

        <button class="btn">Update</button>
    </form>
</div>

@endsection
