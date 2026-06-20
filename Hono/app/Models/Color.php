<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Color extends Model
{
    public static $productColor,$name;

    public static function newProductColor($colorNames,$colorCodes,$productId)
    {
        foreach ($colorNames as $key => $colorName)
        {
            $color = new Color();

            $color->product_id = $productId;

            $color->name = $colorName;

            $color->color = $colorCodes[$key];

            $color->save();
        }
    }
}
