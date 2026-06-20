<?php

namespace App\Http\Controllers;

use App\Models\Brand;
use App\Models\Category;
use App\Models\Color;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use function Termwind\ValueObjects\p;
use App\Http\Requests\storeProductRequest;


class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.product.index',['products' => Product::all()]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.product.create', [
            'categories' => Category::all(),
            'brands'     => Brand::all(),

        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(storeProductRequest $request)
    {
        $productId = Product::newProduct($request);

        if($request->file('other_image'))
        {
            ProductImage::newProductImage(
                $request->file('other_image'),
                $productId
            );
        }

        Color::newProductColor(
            $request->color_name,
            $request->color_code,
            $productId
        );

        return back()->with('message', 'Product Create Successfully.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Product $product)
    {
        return view('admin.product.detail',['product'=>$product]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        return view('admin.product.edit',[
            'product'=>$product,
            'categories' => Category::all(),
            'brands'     => Brand::all(),
            'colors'     => Color::all(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        Product::updateProduct($request,$product->id);
        if ($request->file('other_image'))
        {
            ProductImage::updateProductImage($request->file('other_image'),$product->id);
        }
        return redirect('/product')->with('message','Update Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        Product::destroyProduct($product->id);
        ProductImage::deleteProductOtherImage($product->id);
        return redirect('/product')->with('message','Delete Successfully.');
    }
}
