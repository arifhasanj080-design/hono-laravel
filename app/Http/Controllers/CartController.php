<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Cart;

class CartController extends Controller
{
    public function cart()
    {
        return view('website.cart.index',['cart_products' => Cart::content()]);
    }
    public function addToCart(Request $request, $id)
    {
        $product = Product::find($id);
        Cart::add([
            'id'        => $product->id,
            'name'      => $product->product_name,
            'qty'       => $request->qty,
            'price'     => $product->selling_price,
            'weight'    => 0,
            'options'   => [
                'image'     => $product->image,
                'category'  => $product->category->name,
                'brand'     => $product->brand->name,
            ]]);
        return redirect('/product-cart')->with('message','Cart Product Add Successfully.');
    }
    public function updateToCart(Request $request,$rowId)
    {
        Cart::update($rowId, $request->qty);
        return redirect('/product-cart')->with('message','Cart Product Update Successfully.');
    }
    public function removeToCart($rowId)
    {
        Cart::remove($rowId);
        return redirect('/product-cart')->with('message','Cart Product Remove Successfully.');

    }
}
