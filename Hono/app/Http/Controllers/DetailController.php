<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class DetailController extends Controller
{
    public function detail($id)
    {
        return view('website.detail.index',['products' => Product::with(['category','brand'])->latest()->paginate(10)]);
    }
}
