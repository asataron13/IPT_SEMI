@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Return Item</h2>

    <form method="POST" action="/borrows/{{ $borrow->id }}">
        @csrf
        @method('PUT')

        <select name="status">
            <option value="Returned">Returned</option>
        </select><br><br>

        <button class="btn">Confirm Return</button>
    </form>
</div>

@endsection
