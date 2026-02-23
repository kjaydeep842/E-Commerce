<?php

namespace App\Http\Controllers;

use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\OrderTracking;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ShippingAddress;
use App\Mail\OrderPlaced;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class CheckoutController extends Controller
{

    public function index()
    {
        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $addresses = auth()->user()->shippingAddresses()->get();
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        return view('checkout.index', compact('cart', 'subtotal', 'addresses'));
    }

    public function applyCoupon(Request $request)
    {
        $request->validate(['coupon_code' => 'required|string']);
        $coupon = Coupon::where('code', strtoupper($request->coupon_code))->first();
        $cart = session()->get('cart', []);
        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));

        if (!$coupon || !$coupon->isValid()) {
            return back()->with('error', 'Invalid or expired coupon code.');
        }

        if ($subtotal < $coupon->min_order_amount) {
            return back()->with('error', "Minimum order amount is ₹{$coupon->min_order_amount} for this coupon.");
        }

        session()->put('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $coupon->calculateDiscount($subtotal),
        ]);

        return back()->with('success', "Coupon '{$coupon->code}' applied!");
    }

    public function removeCoupon()
    {
        session()->forget('coupon');
        return back()->with('success', 'Coupon removed.');
    }

    public function store(Request $request)
    {
        $request->validate([
            'payment_method' => 'required|in:stripe,cod',
            'address_id' => 'nullable|exists:shipping_addresses,id',
            'full_name' => 'required_without:address_id|nullable|string|max:100',
            'phone' => 'required_without:address_id|nullable|string|max:20',
            'address_line1' => 'required_without:address_id|nullable|string|max:255',
            'city' => 'required_without:address_id|nullable|string|max:100',
            'state' => 'required_without:address_id|nullable|string|max:100',
            'pincode' => 'required_without:address_id|nullable|string|max:20',
        ]);

        $cart = session()->get('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $subtotal = array_sum(array_map(fn($item) => $item['price'] * $item['quantity'], $cart));
        $couponData = session()->get('coupon');
        $discount = $couponData['discount'] ?? 0;
        $total = $subtotal - $discount;

        DB::beginTransaction();
        try {
            // Shipping address
            if ($request->address_id) {
                $address = ShippingAddress::findOrFail($request->address_id);
            } else {
                $address = ShippingAddress::create([
                    'user_id' => auth()->id(),
                    'full_name' => $request->full_name,
                    'phone' => $request->phone,
                    'address_line1' => $request->address_line1,
                    'address_line2' => $request->address_line2,
                    'city' => $request->city,
                    'state' => $request->state,
                    'pincode' => $request->pincode,
                    'country' => $request->country ?? 'India',
                ]);
            }

            // Create order
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'shipping_address_id' => $address->id,
                'coupon_id' => $couponData['id'] ?? null,
                'subtotal' => $subtotal,
                'discount' => $discount,
                'shipping_charge' => 0,
                'total' => $total,
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $request->payment_method,
                'notes' => $request->notes,
            ]);

            // Create order items + deduct stock
            foreach ($cart as $item) {
                $product = Product::findOrFail($item['id']);
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $item['name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
                $product->decrement('stock', $item['quantity']);
            }

            // Increment coupon usage
            if ($couponData) {
                Coupon::find($couponData['id'])?->increment('used_count');
            }

            // Initial tracking entry
            OrderTracking::create([
                'order_id' => $order->id,
                'status' => 'ordered',
                'note' => 'Order placed successfully.',
            ]);

            // Send Confirmation Email
            try {
                Mail::to($order->user->email)->send(new OrderPlaced($order));
            } catch (\Exception $e) {
                // Ignore mail failures in dev
            }

            // Stripe payment
            if ($request->payment_method === 'stripe') {
                Stripe::setApiKey(config('services.stripe.secret'));
                $paymentIntent = PaymentIntent::create([
                    'amount' => (int) ($total * 100),
                    'currency' => 'inr',
                    'metadata' => ['order_number' => $order->order_number],
                ]);

                Payment::create([
                    'order_id' => $order->id,
                    'transaction_id' => $paymentIntent->id,
                    'payment_gateway' => 'stripe',
                    'amount' => $total,
                    'status' => 'pending',
                    'gateway_response' => ['client_secret' => $paymentIntent->client_secret],
                ]);

                session()->forget(['cart', 'coupon']);
                DB::commit();

                return view('checkout.stripe_payment', compact('order', 'paymentIntent'));
            }

            // COD
            $order->update(['payment_status' => 'pending']);
            Payment::create([
                'order_id' => $order->id,
                'payment_gateway' => 'cod',
                'amount' => $total,
                'status' => 'pending',
            ]);

            session()->forget(['cart', 'coupon']);
            DB::commit();

            return redirect()->route('checkout.success', $order->order_number);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Order failed: ' . $e->getMessage());
        }
    }

    public function stripeCallback(Request $request, Order $order)
    {
        // Called by Stripe.js after payment confirmation
        $order->update(['payment_status' => 'paid', 'status' => 'confirmed']);
        $order->payment?->update(['status' => 'success', 'transaction_id' => $request->payment_intent]);
        OrderTracking::create([
            'order_id' => $order->id,
            'status' => 'confirmed',
            'note' => 'Payment received. Order confirmed.',
        ]);
        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)
            ->where('user_id', auth()->id())
            ->with(['items', 'shippingAddress'])
            ->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
