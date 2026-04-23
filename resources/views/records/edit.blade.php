@extends('layouts.app')

@section('content')

<h2>Edit Record</h2>

<form method="POST" action="{{ route('records.update', $record->id) }}">
@csrf
@method('PUT')

<div class="mb-2">
    <input type="text" name="name" value="{{ $record->name }}" class="form-control">
</div>

<div class="mb-2">
    <input type="email" name="email" value="{{ $record->email }}" class="form-control">
</div>

<div class="mb-2">
    <input type="text" name="phone" value="{{ $record->phone }}" class="form-control">
</div>

<button class="btn btn-primary">Update</button>

</form>

@endsection