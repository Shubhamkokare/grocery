<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ $category->name }} | Zomato Clone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        /* NAVBAR */
.navbar {
    position: sticky;
    top: 0;
    background: #fff;
    padding: 15px 60px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #eee;
    z-index: 100;
}

.nav-left {
    display: flex;
    align-items: center;
    gap: 20px;
}

.logo {
    color: #e23744;
    font-weight: 600;
    cursor: pointer;
}

.location {
    border: 1px solid #ddd;
    padding: 6px 12px;
    border-radius: 20px;
    font-size: 14px;
    cursor: pointer;
}

.nav-center input {
    width: 380px;
    padding: 10px 15px;
    border-radius: 25px;
    border: 1px solid #ddd;
    outline: none;
}

.nav-right a {
    margin-left: 20px;
    text-decoration: none;
    color: #333;
    font-weight: 500;
}

.cart-count {
    background: #60b246;
    color: #fff;
    padding: 2px 6px;
    border-radius: 50%;
    font-size: 12px;
    margin-left: 5px;
}

        body {
            font-family: 'Poppins', sans-serif;
            background: #ffffff;
            margin: 0;
        }

        /* TOP NAV */
        .top-nav {
            padding: 20px 60px;
            border-bottom: 1px solid #eee;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .top-nav h2 {
            color: #e23744;
        }

        /* CATEGORY HEADER */
        .category-header {
            padding: 40px 60px 20px;
        }

        .category-header h1 {
            font-size: 36px;
            font-weight: 600;
        }

        .category-header p {
            color: #555;
            margin-top: 8px;
        }

        /* FILTER BAR */
        .filter-bar {
            padding: 0 60px 20px;
        }

        .filter-bar button {
            background: #fff;
            border: 1px solid #ddd;
            padding: 8px 16px;
            border-radius: 20px;
            margin-right: 10px;
            cursor: pointer;
        }

        /* PRODUCTS GRID */
        .container {
            padding: 20px 60px 60px;
        }

        .products {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 30px;
        }

        .product-card {
            border-radius: 18px;
            overflow: hidden;
            cursor: pointer;
            transition: 0.3s;
        }

        .product-card:hover {
            transform: scale(1.02);
        }

        .product-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 18px;
        }

        .product-info {
            padding: 12px 5px;
        }

        .product-info h3 {
            font-size: 18px;
            margin-bottom: 4px;
        }

        .product-info p {
            font-size: 14px;
            color: #666;
        }

        .price {
            font-weight: 600;
            margin-top: 6px;
        }

        .add-btn {
            margin-top: 10px;
            display: inline-block;
            padding: 6px 14px;
            border: 1px solid #e23744;
            color: #e23744;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
        }

        .add-btn:hover {
            background: #e23744;
            color: #fff;
        }
    </style>
</head>
<body>

<!-- TOP NAV -->
<!-- NAVBAR -->
<nav class="navbar">
    <div class="nav-left">
        <h2 class="logo">Zomato</h2>

        <div class="location">
            <span>Other</span>
            <small>▼</small>
        </div>
    </div>

    <div class="nav-center">
        <input type="text" placeholder="Search for restaurants and food">
    </div>

    <div class="nav-right">
        <a href="#">Offers</a>
          <a href="#">cart</a>
        <a href="#">Help</a>

        @if(session()->has('customer_id'))
            <a href="#">Profile</a>
            <a href="#">Cart <span class="cart-count">1</span></a>
        @else
            <a href="{{ route('customer.login') }}">Sign In</a>
        @endif
    </div>
</nav>

<!-- CATEGORY INFO -->
<div class="category-header">
    <h1>{{ $category->name }}</h1>
    <p>{{ $category->description }}</p>
</div>

<!-- FILTER -->
<div class="filter-bar">
    <button>Filter</button>
    <button>Sort By</button>
</div>

<!-- PRODUCTS -->
<div class="container">
    <div class="products">

        @forelse($products as $product)
        <a href="{{ route('ShopCategoryProduct',[
    'shop_id' => $product->shop_id,
    'category_id' => $product->category_id
])}}">
            <div class="product-card">
                <img src="{{ $product->image
                    ? asset('storage/'.$product->image)
                    : asset('images/no-image.png') }}">
</a>
                <div class="product-info">
                    <h3>{{ $product->name }}</h3>
                    <p>{{ Str::limit($product->description, 50) }}</p>
                    <div class="price">₹{{ $product->shop->shop_name }}</div>
                    <a href="#" class="add-btn">ADD</a>
                </div>
            </div>
        @empty
            <p>No products found</p>
        @endforelse

    </div>
</div>

</body>
</html>
