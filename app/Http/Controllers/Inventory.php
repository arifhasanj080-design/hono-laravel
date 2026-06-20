<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class Inventory extends Controller
{
    public function index()
    {
        return view('admin.inventory.index',['products' => Product::all()]);
    }
    public function edit($id)
    {
        return view('admin.inventory.edit',['product' => Product::find($id)]);
    }
    public function updateInventory(Request $request,$id)
    {
        $product = Product::find($id);
        $product->product_stock = $request->product_stock;
        $product->product_sku = $request->product_sku;
        $product->save();

        return redirect('/inventory')->with('message','Product Update Successfully.');
    }
    public function deleteInventory($id)
    {
        $product = Product::find($id);
        $product->delete();

        return redirect('/inventory')->with('message','Product Delete Successfully.');
    }
}
