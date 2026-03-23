@extends('layouts.app')

@section('content')

<div class="card">
    <h2>Dashboard</h2>
</div>

<div class="card">
    <p>Total Items: {{ $totalItems }}</p>
    <p>Borrowed: {{ $borrowed }}</p>
    <p>Returned: {{ $returned }}</p>
</div>

@endsection
