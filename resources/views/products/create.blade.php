@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Add New Product</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('products.store') }}"
              method="POST">
            @csrf

            <div class="form-group">
                <label>Name:</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ old('name') }}"
                       placeholder="Product name">
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description"
                          class="form-control"
                          rows="4"
                          placeholder="Product description">
                    {{ old('description') }}
                </textarea>
            </div>

            <div class="form-group">
                <label>Price:</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ old('price') }}"
                       placeholder="0.00"
                       step="0.01">
            </div>

            <div class="form-group">
                <label>Quantity:</label>
                <input type="number"
                       name="quantity"
                       class="form-control"
                       value="{{ old('quantity') }}"
                       placeholder="0">
            </div>

            <button type="submit"
                    class="btn btn-success">
                Save Product
            </button>

            <a href="{{ route('products.index') }}"
               class="btn btn-danger">
                Cancel
            </a>
        </form>
    </div>
@endsection