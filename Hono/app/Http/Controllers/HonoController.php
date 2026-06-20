<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HonoController extends Controller
{
    public function index()
    {
        return view('website.home.index',['products' => Product::with(['category','brand'])->latest()->paginate(10)]);
    }
}
