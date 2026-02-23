<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        if ($product->isOutOfStock()) {
            return back()->with('error', 'This product is out of stock.');
        }

        $cart = session()->get('cart', []);
        $qty = $request->quantity;

        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity'] += $qty;
        } else {
            $primaryImage = $product->primaryImage?->image_path ?? ($product->images->first()?->image_path ?? null);
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->current_price,
                'quantity' => $qty,
                'image' => $primaryImage,
                'slug' => $product->slug,
            ];
        }

        session()->put('cart', $cart);

        if ($request->ajax()) {
            return response()->json(['success' => true, 'cartCount' => count($cart)]);
        }

        return back()->with('success', '"' . $product->name . '" added to cart!');
    }

    public function update(Request $request, $productId)
    {
        $request->validate(['quantity' => 'required|integer|min:1|max:99']);

        $cart = session()->get('cart', []);
        if (isset($cart[$productId])) {
            $cart[$productId]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', 'Cart updated.');
    }

    public function remove($productId)
    {
        $cart = session()->get('cart', []);
        unset($cart[$productId]);
        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear()
    {
        session()->forget('cart');
        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function count()
    {
        return response()->json(['count' => count(session()->get('cart', []))]);
    }
}
