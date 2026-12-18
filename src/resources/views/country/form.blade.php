@extends('layout')

@section('content')

    <h1>{{ $title }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">Please fix the errors!</div>
    @endif

    <form method="post" action="{{ $country->exists ? '/countries/patch/' . $country->id : '/countries/put' }}">
        @csrf

        <div class="mb-3">
            <label for="country-name" class="form-label">Country name</label>

            <input
                type="text"
                class="form-control @error('name') is-invalid @enderror"
                id="country-name"
                name="name"
                value="{{ old('name', $country->name) }}">

            @error('name')
                <p class="invalid-feedback">{{ $errors->first('name') }}</p>
            @enderror

        </div>

        <button type="submit" class="btn btn-primary">
            {{ $country->exists ? 'Edit country' : 'Add country' }}
        </button>

    </form>

@endsection