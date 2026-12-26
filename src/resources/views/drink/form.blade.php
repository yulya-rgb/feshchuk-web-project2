@extends('layout')

@section('content')
    <h1>{{ $title }}</h1>

    @if ($errors->any())
        <div class="alert alert-danger">Please fix the validation errors!</div>
    @endif

    <form
        method="post"
        action="{{ $drink->exists ? '/drinks/patch/' . $drink->id : '/drinks/put' }}"
        enctype="multipart/form-data"
    >
        @csrf

        <div class="mb-3">
            <label for="drink-name" class="form-label">Name</label>
            <input
                type="text"
                id="drink-name"
                name="name"
                value="{{ old('name', $drink->name) }}"
                class="form-control @error('name') is-invalid @enderror"
            >
            @error('name')
                <p class="invalid-feedback">{{ $errors->first('name') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drink-country" class="form-label">Country</label>
            <select
                id="drink-country"
                name="country_id"
                class="form-select @error('country_id') is-invalid @enderror"
            >
                <option value="">Choose the country!</option>
                @foreach($countries as $country)
                    <option
                        value="{{ $country->id }}"
                        @if ($country->id == old('country_id', $drink->country->id ?? false)) selected @endif
                    >{{ $country->name }}</option>
                @endforeach
            </select>
            @error('country_id')
                <p class="invalid-feedback">{{ $errors->first('country_id') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drink-category" class="form-label">Category</label>
            <select
                id="drink-category"
                name="category_id"
                class="form-select @error('category_id') is-invalid @enderror"
            >
                <option value="">Choose the category!</option>
                @foreach($categories as $category)
                    <option
                        value="{{ $category->id }}"
                        @if ($category->id == old('category_id', $drink->category->id ?? false)) selected @endif
                    >{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')
                <p class="invalid-feedback">{{ $errors->first('category_id') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drink-description" class="form-label">Description</label>
            <textarea
                id="drink-description"
                name="description"
                class="form-control @error('description') is-invalid @enderror"
            >{{ old('description', $drink->description) }}</textarea>
            @error('description')
                <p class="invalid-feedback">{{ $errors->first('description') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drink-year" class="form-label">Year</label>
            <input
                type="number" max="{{ date('Y') + 1 }}" step="1"
                id="drink-year"
                name="year"
                value="{{ old('year', $drink->year) }}"
                class="form-control @error('year') is-invalid @enderror"
            >
            @error('year')
                <p class="invalid-feedback">{{ $errors->first('year') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drink-price" class="form-label">Price</label>
            <input
                type="number" min="0.00" step="0.01" lang="en"
                id="drink-price"
                name="price"
                value="{{ old('price', $drink->price) }}"
                class="form-control @error('price') is-invalid @enderror"
            >
            @error('price')
                <p class="invalid-feedback">{{ $errors->first('price') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <label for="drink-image" class="form-label">Image</label>
            @if ($drink->image)
                <img
                    src="{{ asset('images/' . $drink->image) }}"
                    class="img-fluid img-thumbnail d-block mb-2"
                    alt="{{ $drink->name }}"
                >
            @endif
            <input
                type="file" accept="image/png, image/webp, image/jpeg"
                id="drink-image"
                name="image"
                class="form-control @error('image') is-invalid @enderror"
            >
            @error('image')
                <p class="invalid-feedback">{{ $errors->first('image') }}</p>
            @enderror
        </div>

        <div class="mb-3">
            <div class="form-check">
                <input
                    type="checkbox"
                    id="drink-display"
                    name="display"
                    value="1"
                    class="form-check-input @error('display') is-invalid @enderror"
                    @if (old('display', $drink->display)) checked @endif
                >
                <label class="form-check-label" for="drink-display">
                    Publish
                </label>
                @error('display')
                    <p class="invalid-feedback">{{ $errors->first('display') }}</p>
                @enderror
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ $drink->exists ? 'Update' : 'Create' }}
        </button>
    </form>
@endsection