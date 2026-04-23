@extends('layouts.app')

@section('content')

<h2>Add Record</h2>

<form method="POST" action="{{ route('records.store') }}">
@csrf

<div class="mb-2">
    <input type="text" name="name" class="form-control" placeholder="Name">
</div>

<div class="mb-2">
    <input type="email" name="email" class="form-control" placeholder="Email">
</div>

<div class="mb-2">
    <input type="text" name="phone" class="form-control" placeholder="Phone">
</div>

<button class="btn btn-success">Save</button>

</form>

@endsection