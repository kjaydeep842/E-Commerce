<x-mail::message>
    # Order Confirmation

    Thank you for your order, {{ $order->user->name }}!

    Your order **{{ $order->order_number }}** has been placed successfully and is being processed.

    <x-mail::table>
        | Product | Qty | Price |
        | :--- | :---: | :--- |
        @foreach($order->items as $item)
            | {{ $item->product_name }} | {{ $item->quantity }} | ₹{{ number_format($item->subtotal, 0) }} |
        @endforeach
        | **Total** | | **₹{{ number_format($order->total, 0) }}** |
    </x-mail::table>

    **Payment Method:** {{ strtoupper($order->payment_method) }}
    **Shipping Address:**
    {{ $order->shippingAddress->full_address }}

    <x-mail::button :url="route('orders.show', $order->id)">
        Track Your Order
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>