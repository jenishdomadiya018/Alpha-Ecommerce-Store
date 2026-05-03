<h2>Hello {{ $order->user->name }}</h2>

<p>
    Your order <strong>#{{ $order->number }}</strong> is now
    <b>out for delivery</b>.
</p>

<p><strong>Delivery Boy Details:</strong></p>
<ul>
    <li>Name: {{ $deliveryBoy->name }}</li>
    <li>Phone: {{ $deliveryBoy->mobile}}</li>
</ul>

<p>Please keep your phone reachable 😊</p>
