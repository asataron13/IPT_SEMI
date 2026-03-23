@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Borrow Item</h2>

    <form method="POST" action="/borrows">
        @csrf

        <select name="item_id">
            @foreach($items as $item)
                <option value="{{ $item->id }}">
                    {{ $item->name }} (Stock: {{ $item->available_stock }})
                </option>
            @endforeach
        </select><br><br>

        <input type="number" name="quantity" placeholder="Quantity"><br><br>

        <button class="btn">Borrow</button>
    </form>
</div>

@endsection
