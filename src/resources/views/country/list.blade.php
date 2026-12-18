@extends('layout')

@section('content')

    <h1>{{ $title }}</h1>

    @if (count($items) > 0)

        <table class="table table-striped table-hover table-sm">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>

            @foreach($items as $country)
            <tr>
                <td>{{ $country->id }}</td>
                <td>{{ $country->name }}</td>
                <td>Edit / Delete</td>
            </tr>
            @endforeach

            </tbody>
        </table>

    @else

        <p>No entries found in database</p>

    @endif

    <a href="/countries/create" class="btn btn-primary">Add new</a>

@endsection