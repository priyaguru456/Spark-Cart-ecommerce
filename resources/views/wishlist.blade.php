<!DOCTYPE html>
<html>
<head>
    <title>Wishlist - SparkCart</title>
    <style>
        body { font-family:Arial; background:#f4f6f9; }
        .box { width:70%; margin:30px auto; background:white; padding:20px; border-radius:10px; }
        .item { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #ddd; }
        .btn { background:#2563eb; color:white; padding:6px 10px; border-radius:5px; text-decoration:none; }
    </style>
</head>
<body>

<h2 style="text-align:center;">Your Wishlist</h2>

<div class="box">
@foreach($wishlistItems as $item)
    <div class="item">
        <span>{{ $item->product->name }} - ₹{{ $item->product->price }}</span>

        <form method="POST" action="{{ route('cart.add', $item->product->id) }}">
            @csrf
            <button class="btn">Add to Cart</button>
        </form>
    </div>
@endforeach
</div>

</body>
</html>
