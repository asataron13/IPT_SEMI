@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Add Item</h2>

    <form method="POST" action="/items">
        @csrf

        <input type="text" name="name" placeholder="Item Name" required><br><br>
        <input type="number" name="quantity" placeholder="Quantity" required><br><br>

        <button class="btn">Save</button>
    </form>
</div>

@endsection
