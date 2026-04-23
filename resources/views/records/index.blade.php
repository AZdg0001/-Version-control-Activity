@extends('layouts.app')

@section('content')

<h2>Dashboard - Records</h2>

<a href="{{ route('records.create') }}" class="btn btn-primary mb-3">Add New</a>

<table class="table table-bordered bg-white">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Actions</th>
    </tr>

    @foreach($records as $record)
    <tr>
        <td>{{ $record->id }}</td>
        <td>{{ $record->name }}</td>
        <td>{{ $record->email }}</td>
        <td>{{ $record->phone }}</td>
        <td>
            <a href="{{ route('records.edit', $record->id) }}" class="btn btn-warning btn-sm">Edit</a>

            <form action="{{ route('records.destroy', $record->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">Delete</button>
            </form>
        </td>
    </tr>
    @endforeach

</table>

@endsection