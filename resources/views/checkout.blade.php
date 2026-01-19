<!DOCTYPE html>
<html>
<head>
    <title>Checkout - SparkCart</title>
    <style>
        body { font-family:Arial; background:#f4f6f9; }
        .checkout { width:50%; margin:40px auto; background:white; padding:30px; border-radius:10px; }
        input, textarea { width:100%; padding:10px; margin-bottom:15px; }
        button { padding:10px; width:100%; background:#16a34a; color:white; border:none; border-radius:6px; }
    </style>
</head>
<body>

<div class="checkout">
    <h2>Checkout</h2>

    <p><strong>Payment Method:</strong> Cash on Delivery</p>

    <form method="POST" action="#">
        @csrf
        <textarea readonly>{{ auth()->user()->address }}</textarea>
        <button type="submit">Place Order</button>
    </form>
</div>

</body>
</html>
