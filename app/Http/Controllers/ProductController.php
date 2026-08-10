<?php
namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // GET all products
    public function index()
    {
        $products = Product::all();
        //dd($products);
        return view('products.index', compact('products'));
    }

    // Show create form
    public function create()
    {
        return view('products.create');
    }

    // POST save product
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer',
        ]);

        Product::create($request->all());
        return redirect()->route('products.index')
            ->with('success', 'Product created!');
    }

    // Show single product
    public function show($id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    // Show edit form
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('products.edit', compact('product'));
    }

    // PUT update product
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required',
            'description' => 'required',
            'price'       => 'required|numeric',
            'quantity'    => 'required|integer',
        ]);

        $product = Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('products.index')
            ->with('success', 'Product updated!');
    }

    // DELETE product
    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete(); // ← soft delete!
        return redirect()->route('products.index')
            ->with('success', 'Product deleted!');
    }

    // Restore soft deleted product
    public function restore($id)
    {
        Product::withTrashed()->findOrFail($id)->restore();
        return redirect()->route('products.index')
            ->with('success', 'Product restored!');
    }
}
