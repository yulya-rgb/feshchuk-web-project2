@extends('layout')

@section('content')
    <h1>{{ $title }}</h1>

    @if (count($items) > 0)
        <table class="table table-sm table-hover table-striped">
            <thead class="thead-light">
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Country</th>
                    <th>Category</th>
                    <th>Year</th>
                    <th>Price</th>
                    <th>Published</th>
                    <th>&nbsp;</th>
                </tr>
            </thead>
            <tbody>
                @foreach($items as $drink)
                    <tr>
                        <td>{{ $drink->id }}</td>
                        <td>{{ $drink->name }}</td>
                        <td>{{ $drink->country->name }}</td>
                        <td>{{ $drink->category->name ?? '' }}</td>
                        <td>{{ $drink->year }}</td>
                        <td>&euro; {{ number_format($drink->price, 2, '.') }}</td>
                        <td>{!! $drink->display ? '&#x2714;' : '&#x274C;' !!}</td>
                        <td>
                            <a
                                href="/drinks/update/{{ $drink->id }}"
                                class="btn btn-outline-primary btn-sm"
                            >Edit</a> /
                            <form
                                method="post"
                                action="/drinks/delete/{{ $drink->id }}"
                                class="d-inline deletion-form"
                            >
                                @csrf
                                <button
                                    type="submit"
                                    class="btn btn-outline-danger btn-sm"
                                >Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>No entries found in database</p>
    @endif

    <a href="/drinks/create" class="btn btn-primary">Add new drink</a>
@endsection