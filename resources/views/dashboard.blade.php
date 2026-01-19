<!DOCTYPE html>
<html>
<head>
    <title>SparkCart Dashboard</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <style>
        body { font-family: Arial; background:#f4f6f9; }
        .nav { background:#111827; padding:15px; color:white; }
        .nav a { color:white; margin-right:15px; text-decoration:none; }
        .products { display:grid; grid-template-columns:repeat(auto-fill,minmax(250px,1fr)); gap:20px; padding:20px; }
        .card { background:white; padding:15px; border-radius:10px; box-shadow:0 4px 10px rgba(0,0,0,.1); }
        .card img { width:100%; height:180px; object-fit:cover; border-radius:10px; }
        .btn { display:inline-block; padding:8px 12px; background:#2563eb; color:white; border-radius:6px; text-decoration:none; margin-top:5px; }
        .btn.wish { background:#dc2626; }
    </style>
</head>
<body>

<div class="nav">
    <strong>SparkCart</strong>
    <a href="{{ route('dashboard') }}">Dashboard</a>
    <a href="{{ route('cart') }}">Cart</a>
    <a href="{{ route('wishlist') }}">Wishlist</a>
    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
       Logout
    </a>
</div>

<form id="logout-form" method="POST" action="{{ route('logout') }}">
    @csrf
</form>

<div class="products">
@foreach($products as $product)
    <div class="card">
        <img src="{{ $product->image ?? 'https://via.placeholder.com/300' }}">
        <h3>{{ $product->name }}</h3>
        <p>₹{{ $product->price }}</p>

        <form method="POST" action="{{ route('cart.add', $product->id) }}">
            @csrf
            <button class="btn">Add to Cart</button>
        </form>

        <form method="POST" action="{{ route('wishlist.add', $product->id) }}">
            @csrf
            <button class="btn wish">Wishlist</button>
        </form>
    </div>
@endforeach
</div>

</body>
</html>
