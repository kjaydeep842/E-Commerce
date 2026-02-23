<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class OrderController extends Controller
{

    public function index()
    {
        $orders = auth()->user()->orders()
            ->with(['items', 'latestTracking'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        if ($order->user_id !== auth()->id())
            abort(403);

        $order->load(['items.product.primaryImage', 'tracking', 'shippingAddress', 'payment']);

        $trackingStages = ['ordered', 'confirmed', 'processing', 'shipped', 'out_for_delivery', 'delivered'];

        return view('orders.show', compact('order', 'trackingStages'));
    }

    public function downloadInvoice(Order $order)
    {
        if ($order->user_id !== auth()->id())
            abort(403);

        $order->load(['items', 'shippingAddress', 'user']);
        $pdf = Pdf::loadView('orders.invoice', compact('order'));

        return $pdf->download("invoice-{$order->order_number}.pdf");
    }
}
