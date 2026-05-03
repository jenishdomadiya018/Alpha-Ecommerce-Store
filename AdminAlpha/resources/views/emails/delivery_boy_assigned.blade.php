<h2>Hello {{ $order->user->name }}</h2>

<p>Your order <strong>#{{ $order->number}}</strong> has been picked up.</p>

<h4>Delivery Boy Details</h4>
<ul>
    <li><strong>Name:</strong> {{ $deliveryBoy->name }}</li>
    <li><strong>Phone:</strong> {{ $deliveryBoy->mobile }}</li>
</ul>

<p>Your order will reach you soon 😊</p>
