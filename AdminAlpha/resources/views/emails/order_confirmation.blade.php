<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Order Confirmed</title>
</head>
<body>

    <h2>Thank you for your order 🎉</h2>

    <p><strong>Order Number:</strong> {{ $order->order_number }}</p>
    <p><strong>Payment Method:</strong> {{ strtoupper($order->payment_method) }}</p>
    <p><strong>Order Status:</strong> Confirmed</p>

    <p>
        <strong>Total Amount:</strong> ₹{{ $order->total_amount }}
    </p>

    <p>
        <strong>Delivery Address:</strong><br>
        {{ $order->address }}
    </p>

    <hr>

    <p>
        Estimated Delivery: <br>
        <strong>Within 4–6 working days 🚚</strong>
    </p>

    <br>

    <p>
        Thanks for shopping with us ❤️<br>
        <b>Your Store Team</b>
    </p>

</body>
</html>
