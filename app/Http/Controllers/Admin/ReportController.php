<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::where('payment_status', 'paid');

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', $request->to);
        }

        $orders = $query->with(['user', 'items'])->latest()->get();
        $totalRevenue = $orders->sum('total');
        $totalOrders = $orders->count();

        return view('admin.reports.index', compact('orders', 'totalRevenue', 'totalOrders'));
    }

    public function exportPdf(Request $request)
    {
        $query = Order::where('payment_status', 'paid');
        if ($request->filled('from'))
            $query->whereDate('created_at', '>=', $request->from);
        if ($request->filled('to'))
            $query->whereDate('created_at', '<=', $request->to);

        $orders = $query->with(['user', 'items'])->latest()->get();
        $totalRevenue = $orders->sum('total');

        $pdf = Pdf::loadView('admin.reports.pdf', compact('orders', 'totalRevenue'))
            ->setPaper('a4', 'landscape');

        $filename = 'sales-report-' . now()->format('Y-m-d') . '.pdf';
        return $pdf->download($filename);
    }
}
