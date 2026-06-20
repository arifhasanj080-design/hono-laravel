<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    public static $category,$image,$imageExtension,$imageName,$directory,$imageUrl;

    private static function getImageUrl($request)
    {
        self::$image            = $request->file('image');
        self::$imageExtension   = self::$image->getClientOriginalExtension();
        self::$imageName        = time().'.'.self::$imageExtension;
        self::$directory        = "upload/category-images/";
        self::$image->move(self::$directory,self::$imageName);
        self::$imageUrl         = self::$directory.self::$imageName;
        return self::$imageUrl;
    }
    public static function newCategory($request)
    {
        self::$imageUrl = self::getImageUrl($request);
        self::$category = new Category();
        self::saveBasicInfo(self::$category,$request,self::$imageUrl);
    }
    public static function updateCategory($request,$id)
    {
        self::$category = Category::find($id);
        if ($request->file('image'))
        {
            if (file_exists(self::$category->image))
            {
                unlink(self::$category->image);
            }
            self::$imageUrl = self::getImageUrl($request);
        }
        else
        {
            self::$imageUrl = self::$category->image;
        }
        self::saveBasicInfo(self::$category,$request,self::$imageUrl);
    }
    public static function destroyCategory($id)
    {
        self::$category = Category::find($id);
        if (file_exists(self::$category->image))
        {
            unlink(self::$category->image);
        }
        self::$category->delete();

    }
    private static function saveBasicInfo($category,$request,$imageUrl)
    {
        $category->name         = $request->name;
        $category->description  = $request->description;
        $category->image        = $imageUrl;
        $category->status       = $request->status;
        $category->save();
    }

}
