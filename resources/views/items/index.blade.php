@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Items</h2>
    <a href="/items/create" class="btn">Add Item</a>
</div>

<div class="card">
<table>
    <tr>
        <th>Name</th>
        <th>Stock</th>
        <th>Available</th>
        <th>Action</th>
    </tr>

    @foreach($items as $item)
    <tr>
        <td>{{ $item->name }}</td>
        <td>{{ $item->quantity }}</td>
        <td>{{ $item->available_stock }}</td>
        <td>
            <a href="/items/{{ $item->id }}/edit" class="btn">Edit</a>

            <form action="/items/{{ $item->id }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>
</div>

@endsection
