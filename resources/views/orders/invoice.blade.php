<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Invoice — {{ $order->order_number }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #1e293b;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 30px;
            border-bottom: 2px solid #7c3aed;
            padding-bottom: 20px;
        }

        .logo {
            font-size: 22px;
            font-weight: bold;
            color: #7c3aed;
        }

        .logo span {
            color: #4f46e5;
        }

        .invoice-no {
            text-align: right;
        }

        .invoice-no h2 {
            font-size: 18px;
            color: #7c3aed;
        }

        .invoice-no p {
            color: #64748b;
            font-size: 11px;
            margin-top: 2px;
        }

        .flex {
            display: flex;
            gap: 20px;
            margin-bottom: 25px;
        }

        .col {
            flex: 1;
        }

        .col h4 {
            font-weight: bold;
            margin-bottom: 6px;
            color: #475569;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .col p {
            color: #334155;
            line-height: 1.6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        thead {
            background: #7c3aed;
            color: white;
        }

        thead th {
            padding: 8px 12px;
            text-align: left;
            font-size: 11px;
            font-weight: 600;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        tbody td {
            padding: 8px 12px;
            border-bottom: 1px solid #e2e8f0;
        }

        .totals {
            text-align: right;
        }

        .totals .row {
            display: flex;
            justify-content: flex-end;
            gap: 40px;
            margin-bottom: 5px;
        }

        .totals .row span:first-child {
            color: #64748b;
        }

        .totals .total {
            font-size: 15px;
            font-weight: bold;
            color: #7c3aed;
            border-top: 2px solid #7c3aed;
            padding-top: 8px;
            margin-top: 5px;
        }

        .footer {
            text-align: center;
            color: #94a3b8;
            font-size: 10px;
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
    </style>
</head>

<body>
    <div class="header">
        <div>
            <div class="logo">Shop<span>Laravel</span></div>
            <p style="color:#64748b; margin-top:4px; font-size:11px;">Your One-Stop Shopping Destination</p>
        </div>
        <div class="invoice-no">
            <h2>INVOICE</h2>
            <p>{{ $order->order_number }}</p>
            <p>{{ $order->created_at->format('d M Y') }}</p>
        </div>
    </div>

    <div class="flex">
        <div class="col">
            <h4>Bill To</h4>
            <p><strong>{{ $order->user->name }}</strong></p>
            <p>{{ $order->user->email }}</p>
        </div>
        @if($order->shippingAddress)
            <div class="col">
                <h4>Ship To</h4>
                <p><strong>{{ $order->shippingAddress->full_name }}</strong></p>
                <p>{{ $order->shippingAddress->phone }}</p>
                <p>{{ $order->shippingAddress->address_line1 }}, {{ $order->shippingAddress->city }},
                    {{ $order->shippingAddress->state }} - {{ $order->shippingAddress->pincode }}</p>
            </div>
        @endif
        <div class="col">
            <h4>Payment Info</h4>
            <p>Method: {{ ucfirst(str_replace('_', ' ', $order->payment_method)) }}</p>
            <p>Status: {{ ucfirst($order->payment_status) }}</p>
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Product</th>
                <th>Unit Price</th>
                <th>Qty</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $i => $item)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $item->product_name }}</td>
                    <td>₹{{ number_format($item->price, 2) }}</td>
                    <td>{{ $item->quantity }}</td>
                    <td>₹{{ number_format($item->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="totals">
        <div class="row"><span>Subtotal</span><span>₹{{ number_format($order->subtotal, 2) }}</span></div>
        @if($order->discount > 0)
            <div class="row"><span>Discount</span><span>− ₹{{ number_format($order->discount, 2) }}</span></div>
        @endif
        <div class="row"><span>Shipping</span><span>FREE</span></div>
        <div class="row total"><span>Total</span><span>₹{{ number_format($order->total, 2) }}</span></div>
    </div>

    <div class="footer">
        Thank you for shopping with ShopLaravel! This is a computer-generated invoice and does not require a signature.
    </div>
</body>

</html>