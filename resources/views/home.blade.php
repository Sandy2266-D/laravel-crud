@extends('layouts.app')

@section('content')
    <div class="card">

        <h1>Welcome to Laravel CRUD! 🚀</h1>
        <p>Simple Product Management System</p>

        <br>

        <!-- Stats -->
        <div style="display: flex; gap: 20px; margin-bottom: 30px;">
            <div style="background: #0070f3;
                        color: white;
                        padding: 20px;
                        border-radius: 8px;
                        flex: 1;
                        text-align: center;">
                <h2> Products</h2>
                <p>Manage your products</p>
                <a href="/products"
                   style="color: white;
                          text-decoration: underline;">
                    View All →
                </a>
            </div>

            <div style="background: green;
                        color: white;
                        padding: 20px;
                        border-radius: 8px;
                        flex: 1;
                        text-align: center;">
                <h2>Add New</h2>
                <p>Add a new product</p>
                <a href="/products/create"
                   style="color: white;
                          text-decoration: underline;">
                    Add Product →
                </a>
            </div>
        </div>

        <!-- Quick Links -->
        <h2>Quick Links:</h2>
        <a href="/products"
           class="btn btn-primary">
           All Products
        </a>
        <a href="/products/create"
           class="btn btn-success">
            Add Product
        </a>

    </div>
@endsection
