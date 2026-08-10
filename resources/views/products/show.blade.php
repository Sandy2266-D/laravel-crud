@extends('layouts.app')

@section('content')
    <div class="card">
        <h1>{{ $product->name }}</h1>
        <p><strong>Description:</strong>
           {{ $product->description }}</p>
        <p><strong>Price:</strong>
           ${{ $product->price }}</p>
        <p><strong>Quantity:</strong>
           {{ $product->quantity }}</p>
        <p><strong>Created:</strong>
           {{ $product->created_at }}</p>

        <a href="{{ route('products.edit', $product->id) }}"
           class="btn btn-warning">Edit</a>

        <a href="{{ route('products.index') }}"
           class="btn btn-primary">Back</a>
    </div>
@endsection
