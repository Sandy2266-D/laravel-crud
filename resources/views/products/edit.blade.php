@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>Edit Product</h1>

        @if($errors->any())
            <div class="alert alert-danger">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form action="{{ route('products.update', $product->id) }}"
              method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label>Name:</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       value="{{ $product->name }}">
            </div>

            <div class="form-group">
                <label>Description:</label>
                <textarea name="description"
                          class="form-control"
                          rows="4">
                    {{ $product->description }}
                </textarea>
            </div>

            <div class="form-group">
                <label>Price:</label>
                <input type="number"
                       name="price"
                       class="form-control"
                       value="{{ $product->price }}"
                       step="0.01">
            </div>

            <div class="form-group">
                <label>Quantity:</label>
                <input type="number"
                       name="quantity"
                       class="form-control"
                       value="{{ $product->quantity }}">
            </div>

            <button type="submit"
                    class="btn btn-success">
                Update Product
            </button>

            <a href="{{ route('products.index') }}"
               class="btn btn-danger">
                Cancel
            </a>
        </form>
    </div>
@endsection