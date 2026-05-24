<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function addProduct()
    {
        return view('add_product');
    }

    public function postAddProduct(Request $request)
    {
        $product = new Product();
        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->description = $request->description;
        $product->save();

        return redirect()->back()->with('product_message', 'product added successfully');
    }

    public function viewProduct()
    {
        $products = Product::all();
        return view('view_product', compact('products'));
    }

    public function deleteProduct(int $id)
    {
        $product = Product::findOrFail($id);

        $product->delete();

        return redirect()->back()->with('delete_message', 'Product Deleted Successfully');
    }

    public function updateProduct(int $id)
    {
        $product = Product::findOrFail($id);

        return view('update_product', compact('product'));
    }

    public function postUpdateProduct(Request $request, int $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;
        $product->description = $request->description;

        $product->save();

        return redirect()->back()->with('update_message', 'Product Updated Successfuly');
    }
}
