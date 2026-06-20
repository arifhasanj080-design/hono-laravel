<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Brand extends Model
{
    public static $brand,$imageUrl,$imageExtension,$image,$directory,$imageName;

    private static function getImageUrl($request)
    {
        self::$image = $request->file('image');
        self::$imageExtension = self::$image->getClientOriginalExtension();
        self::$imageName = time().'.'.self::$imageExtension;
        self::$directory = "upload/brand-images/";
        self::$image->move(self::$directory,self::$imageName);
        self::$imageUrl = self::$directory.self::$imageName;
        return self::$imageUrl;
    }
    public static function newBrand($request)
    {
        self::$imageUrl = self::getImageUrl($request);
        self::$brand = new Brand();
        self::saveBasicInfo(self::$brand,$request,self::$imageUrl);

    }
    public static function updateBrand($request,$id)
    {
        self::$brand = Brand::find($id);
        if ($request->file('image'))
        {
            if (file_exists(self::$brand->image))
            {
                unlink(self::$brand->image);
            }
            self::$imageUrl = self::getImageUrl($request);
        }
        else
        {
            self::$imageUrl = self::$brand->image;
        }
        self::saveBasicInfo(self::$brand,$request,self::$imageUrl);
    }
    public static function destroyBrand($id)
    {
        self::$brand =Brand::find($id);
        if (file_exists(self::$brand->image))
        {
           unlink(self::$brand->image);
        }
        self::$brand->delete();
    }
    private static function saveBasicInfo($brand,$request,$imageUrl)
    {
        $brand->name = $request->name;
        $brand->description = $request->description;
        $brand->image = $imageUrl;
        $brand->status = $request->status;
        $brand->save();
    }
}
