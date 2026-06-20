<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductImage extends Model
{
    public static $product,$productImage,$productImages,$directory,$imageName,$imageUrl,$imageExtension,$image;

    public static function newProductImage($images,$productId)
    {
        foreach ($images as $image)
        {
            self::$imageExtension = $image->getClientOriginalExtension();
            self::$imageName = rand(10000,50000).'.'.self::$imageExtension;
            self::$directory = "upload/product-other-images/";
            $image->move(self::$directory,self::$imageName);
            self::$imageUrl = self::$directory.self::$imageName;

            self::$productImage = new ProductImage();
            self::$productImage->product_id =$productId;
            self::$productImage->image =self::$imageUrl;
            self::$productImage->save();
        }
    }
    public static function updateProductImage($images,$productId)
    {
        self::deleteProductOtherImage($productId);
        self::newProductImage($images,$productId);
    }
    public static function deleteProductOtherImage($productId)
    {
        self::$productImages = ProductImage::where('product_id',$productId)->get();
        foreach (self::$productImages as $productImage)
        {
            if (file_exists($productImage->image))
            {
                unlink($productImage->image);
            }
            $productImage->delete();
        }
    }
}
