@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Borrow Records</h2>
    <a href="/borrows/create" class="btn">Borrow Item</a>
</div>

<div class="card">
<table>
    <tr>
        <th>User</th>
        <th>Item</th>
        <th>Qty</th>
        <th>Status</th>
        <th>Action</th>
    </tr>

    @foreach($borrows as $b)
    <tr>
        <td>{{ $b->user->name }}</td>
        <td>{{ $b->item->name }}</td>
        <td>{{ $b->quantity }}</td>
        <td>{{ $b->status }}</td>
        <td>
            <a href="/borrows/{{ $b->id }}/edit" class="btn">Return</a>
        </td>
    </tr>
    @endforeach

</table>
</div>

@endsection
