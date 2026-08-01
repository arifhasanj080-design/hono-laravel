<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    public static $product,$imageName,$image,$imageUrl,$imageExtension,$directory;

    private static function getImageUrl($request)
    {
        self::$image            = $request->file('image');
        self::$imageExtension   = self::$image->getClientOriginalExtension();
        self::$imageName        = time().'.'.self::$imageExtension;
        self::$directory        = "upload/product-images/";
        self::$image->move(self::$directory,self::$imageName);
        self::$imageUrl         = self::$directory.self::$imageName;
        return self::$imageUrl;
    }
    public static function newProduct($request)
    {
        self::$imageUrl     = self::getImageUrl($request);
        self::$product      = new Product();
        self::saveBasicInfo(self::$product,$request,self::$imageUrl);
        return self::$product->id;
    }
    public static function updateProduct($request,$id)
    {
        self::$product = Product::find($id);
        if ($request->file('image'))
        {
            if (file_exists(self::$product->image))
            {
                unlink(self::$product->image);
            }
            self::$imageUrl = self::getImageUrl($request);
        }
        else
        {
            self::$imageUrl = self::$product->image;
        }
        self::saveBasicInfo(self::$product,$request,self::$imageUrl);
    }
    public static function destroyProduct($id)
    {
        self::$product = Product::find($id);
        if (file_exists(self::$product->image))
        {
            unlink(self::$product->image);
        }
        self::$product->delete();
    }
    private static function saveBasicInfo($product,$request,$imageUrl)
    {
        $product->category_id       = $request->category_id;
        $product->brand_id          = $request->brand_id;
        $product->product_name      = $request->product_name;
        $product->selling_price     = $request->selling_price;
        $product->regular_price     = $request->regular_price;
        $product->product_stock     = $request->product_stock;
        $product->product_slug      = $request->product_slug;
        $product->product_sku       = $request->product_sku;
        $product->meta_keyword      = $request->meta_keyword;
        $product->product_weight    = $request->product_weight;
        $product->product_length    = $request->product_length;
        $product->product_width     = $request->product_width;
        $product->product_height    = $request->product_height;
        $product->material          = $request->material;
        $product->product_warranty  = $request->product_warranty;
        $product->short_description = $request->short_description;
        $product->long_description  = $request->long_description;
        $product->image             = $imageUrl;
        $product->status            = $request->status;
        $product->save();
    }
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    public function brand()
    {
        return $this->belongsTo(Brand::class);
    }
    public function productImages()
    {
        return $this->hasMany(ProductImage::class);
    }
    public function productColor()
    {
        return $this->belongsToMany(Color::class);
    }

}
