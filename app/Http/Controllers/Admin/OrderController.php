<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderTracking;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('payment_status')) {
            $query->where('payment_status', $request->payment_status);
        }
        if ($request->filled('search')) {
            $query->where('order_number', 'like', '%' . $request->search . '%')
                ->orWhereHas('user', fn($q) => $q->where('name', 'like', '%' . $request->search . '%'));
        }

        $orders = $query->paginate(20)->withQueryString();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product.primaryImage', 'shippingAddress', 'tracking', 'payment']);
        $trackingStages = ['ordered', 'confirmed', 'processing', 'shipped', 'out_for_delivery', 'delivered'];
        return view('admin.orders.show', compact('order', 'trackingStages'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,confirmed,processing,shipped,out_for_delivery,delivered,cancelled,returned',
            'payment_status' => 'nullable|in:pending,paid',
            'tracking_number' => 'nullable|string',
            'location' => 'nullable|string',
            'note' => 'nullable|string',
        ]);

        $order->update(['status' => $request->status]);

        if ($request->filled('payment_status')) {
            $order->update(['payment_status' => $request->payment_status]);
        } elseif ($request->status === 'delivered') {
            $order->update(['payment_status' => 'paid']);
        }
        if ($request->status === 'cancelled') {
            // Restore stock
            foreach ($order->items as $item) {
                $item->product?->increment('stock', $item->quantity);
            }
        }

        OrderTracking::create([
            'order_id' => $order->id,
            'status' => $request->status,
            'location' => $request->location,
            'note' => $request->note,
            'tracking_number' => $request->tracking_number,
            'updated_by' => auth()->id(),
        ]);

        return back()->with('success', 'Order status updated.');
    }

    public function invoice(Order $order)
    {
        $order->load(['items', 'shippingAddress', 'user']);
        $pdf = Pdf::loadView('orders.invoice', compact('order'));
        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}
