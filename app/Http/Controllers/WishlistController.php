<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{


    public function index()
    {
        $customer = Auth::guard('customer')->user();

        $wishlists = Wishlist::with('product')
            ->where('customer_id', $customer->id)
            ->get();

        return view('website.wishlist.index', compact('wishlists'));
    }

    public function add($productId)
    {
        $customer = Auth::guard('customer')->user();

        $exists = Wishlist::where('customer_id', $customer->id)
            ->where('product_id', $productId)
            ->first();

        if ($exists) {
            return back()->with('message', 'Already in Wishlist');
        }

        Wishlist::create([
            'customer_id' => $customer->id,
            'product_id'  => $productId,
        ]);

        return back()->with('message', 'Added to Wishlist');
    }

    public function remove($productId)
    {
        $customer = Auth::guard('customer')->user();

        Wishlist::where('customer_id', $customer->id)
            ->where('product_id', $productId)
            ->delete();

        return back()->with('success', 'Removed from Wishlist');
    }


//    public function index()
//    {
//        $customerId = Session::get('customer_id');
//
//        $wishlists = Wishlist::with('product')
//            ->where('customer_id',$customerId)
//            ->get();
//
//        return view('website.wishlist.index', compact('wishlists'));
//    }
//
//    public function add($productId)
//    {
//        $customerId = Session::get('customer_id');
//
//        $exists = Wishlist::where('customer_id', $customerId)
//            ->where('product_id', $productId)
//            ->first();
//
//        if ($exists) {
//            return back()->with('message', 'Already in Wishlist');
//        }
//
//        Wishlist::create([
//            'customer_id'    => $customerId,
//            'product_id' => $productId,
//        ]);
//
//        return back()->with('message', 'Added to Wishlist');
//    }
//
//    public function remove($productId)
//    {
//        $customerId = Session::get('customer_id');
//
//        Wishlist::where('customer_id', $customerId)
//            ->where('product_id', $productId)
//            ->delete();
//
//        return back()->with('success', 'Removed from wishlist');
//    }






//    public function add($productId)
//    {
//        $customer = Auth::guard('customer')->user();
//
//        if (!$customer) {
//            return redirect()->route('customer.login');
//        }
//
//        $exists = Wishlist::where('customer_id',$customer->id)->where('product_id',$productId)->first();
//
//        if ($exists)
//        {
//            return back()->with('message','already in Wishlist');
//        }
//
//        Wishlist::create([
//            'customer_id' => $customer->id,
//            'product_id' => $productId
//        ]);
//
//        return back()->with('message','Added to Wishlist');
//
//    }
//    public function remove($productId)
//    {
//        $customer = Auth::guard('customer')->user();
//
//        Wishlist::where('customer_id', $customer->id)->where('product_id', $productId)->delete();
//
//        return back()->with('success', 'Removed from wishlist');
//    }
}
