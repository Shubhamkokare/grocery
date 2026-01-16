<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $shop->name }} - {{ $category->name }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #fff;
        }

        /* NAVBAR */
        .navbar {
            padding: 18px 60px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar h2 {
            color: #e23744;
            margin: 0;
        }

        .navbar a {
            text-decoration: none;
            color: #333;
            margin-left: 20px;
        }

        /* SHOP HEADER */
        .shop-header {
            padding: 40px 60px;
            display: flex;
            gap: 30px;
        }

        .shop-header img {
            width: 220px;
            height: 160px;
            border-radius: 16px;
            object-fit: cover;
        }

        .shop-info h1 {
            margin: 0;
            font-size: 32px;
        }

        .shop-info p {
            color: #666;
            margin: 6px 0;
        }

        .rating {
            background: #24963f;
            color: #fff;
            padding: 4px 10px;
            border-radius: 6px;
            display: inline-block;
            font-size: 14px;
        }

        /* CATEGORY */
        .category-title {
            padding: 10px 60px;
            font-size: 24px;
            font-weight: 600;
        }

        /* PRODUCTS */
        .products {
            padding: 20px 60px 60px;
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 25px;
        }

        .product-card {
            border: 1px solid #eee;
            border-radius: 16px;
            padding: 15px;
            display: flex;
            justify-content: space-between;
            transition: 0.3s;
        }

        .product-card:hover {
            box-shadow: 0 8px 25px rgba(0,0,0,0.1);
        }

        .product-info h3 {
            margin: 0;
            font-size: 18px;
        }

        .product-info p {
            font-size: 14px;
            color: #666;
            margin: 5px 0;
        }

        .price {
            font-weight: 600;
            margin-top: 8px;
        }

        .product-card img {
            width: 110px;
            height: 90px;
            border-radius: 12px;
            object-fit: cover;
        }

        .add-btn {
            margin-top: 10px;
            padding: 6px 14px;
            border: 1px solid #e23744;
            color: #e23744;
            border-radius: 6px;
            background: none;
            cursor: pointer;
        }

        .add-btn:hover {
            background: #e23744;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<div class="navbar">
    <h2>Zomato</h2>
    <div>
        <a href="#">Search</a>
        <a href="#">Login</a>
        <a href="{{ route('show.cart') }}">Cart</a>
    </div>
</div>

<!-- SHOP HEADER -->
<div class="shop-header">
    <img src="{{ $shop->image ? asset('storage/'.$shop->image) : asset('images/no-image.png') }}">
    <div class="shop-info">
        <h1>{{ $shop->name }}</h1>
        <p>{{ $shop->category ?? 'Restaurant' }}</p>
        <span class="rating">4.2 ★</span>
    </div>
</div>

<!-- CATEGORY -->
<div class="category-title">
    {{ $category->name }}
</div>

<!-- PRODUCTS -->
<div class="products">
    @forelse($products as $product)
        <div class="product-card">
            <div class="product-info">
                <h3>{{ $product->name }}</h3>
                <p>{{ Str::limit($product->description, 60) }}</p>
                <div class="price">₹{{ $product->price }}</div>

                <button class="add-btn" onclick="addToCart({{ $product->id }})">
                    ADD
                </button>
            </div>

            <img src="{{ $product->image ? asset('storage/'.$product->image) : asset('images/no-image.png') }}">
        </div>
    @empty
        <p>No products available</p>
    @endforelse
</div>

<!-- JS -->
<script>
const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

function addToCart(product_id) {

    fetch("{{ route('addtocart') }}", {
        method: "POST",
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": csrfToken
        },
        body: JSON.stringify({ product_id })
    })
    .then(res => res.json())
    .then(data => {

        // ❌ DIFFERENT SHOP → CONFIRM
        if (data.status === 'different_shop') {

            if (confirm(data.message)) {

                fetch("{{ route('cart.clearAndAdd') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": csrfToken
                    },
                    body: JSON.stringify({ product_id })
                })
                .then(res => res.json())
                .then(resp => {
                    alert(resp.message);
                });
            }

        } else {
            // ✅ SUCCESS
            alert(data.message);
        }
    })
    .catch(err => console.error(err));
}
</script>


</body>
</html>
