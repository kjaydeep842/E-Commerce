<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Wishlist;
use Illuminate\Http\Request;

class WishlistController extends Controller
{

    public function index()
    {
        $wishlist = auth()->user()->wishlist()
            ->with(['product.primaryImage'])
            ->paginate(12);

        return view('wishlist.index', compact('wishlist'));
    }

    public function toggle(Product $product)
    {
        $user = auth()->user();
        $exists = Wishlist::where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->first();

        if ($exists) {
            $exists->delete();
            $added = false;
        } else {
            Wishlist::create(['user_id' => $user->id, 'product_id' => $product->id]);
            $added = true;
        }

        if (request()->ajax()) {
            return response()->json([
                'added' => $added,
                'wishlistCount' => $user->wishlist()->count()
            ]);
        }

        return back()->with('success', $added ? 'Added to wishlist.' : 'Removed from wishlist.');
    }

    public function count()
    {
        return response()->json([
            'count' => auth()->user() ? auth()->user()->wishlist()->count() : 0
        ]);
    }
}
