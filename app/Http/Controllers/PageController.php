<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
    public function product()
    {
        return view('website.product.index');
    }
}
