<!DOCTYPE html>
<html>
<head>
    <title>Your Cart - SparkCart</title>
    <style>
        body { font-family:Arial; background:#f4f6f9; }
        table { width:80%; margin:30px auto; border-collapse:collapse; background:white; }
        th, td { padding:15px; border-bottom:1px solid #ddd; text-align:center; }
        th { background:#111827; color:white; }
        .btn { padding:8px 12px; background:#2563eb; color:white; border-radius:6px; text-decoration:none; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Your Cart</h2>

<table>
    <tr>
        <th>Product</th>
        <th>Price</th>
        <th>Qty</th>
        <th>Total</th>
    </tr>

@php $grandTotal = 0; @endphp

@foreach($cartItems as $item)
@php $total = $item->product->price * $item->qty; $grandTotal += $total; @endphp
<tr>
    <td>{{ $item->product->name }}</td>
    <td>₹{{ $item->product->price }}</td>
    <td>{{ $item->qty }}</td>
    <td>₹{{ $total }}</td>
</tr>
@endforeach

<tr>
    <th colspan="3">Grand Total</th>
    <th>₹{{ $grandTotal }}</th>
</tr>
</table>

<div style="text-align:center;">
    <a href="{{ route('checkout') }}" class="btn">Proceed to Checkout</a>
</div>

</body>
</html>
