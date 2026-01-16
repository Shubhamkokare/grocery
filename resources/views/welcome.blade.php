<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Zomato Clone</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            background: #fff;
        }

        /* HEADER */
        header {
            position: absolute;
            width: 100%;
            padding: 20px 60px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #fff;
            z-index: 10;
        }

        header a {
            color: #fff;
            margin-left: 20px;
            text-decoration: none;
            font-weight: 500;
        }

        /* HERO */
        .hero {
            height: 100vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)),
                        url('https://images.unsplash.com/photo-1600891964599-f61ba0e24092') center/cover;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            color: #fff;
            text-align: center;
        }

        .hero h1 {
            font-size: 60px;
            font-weight: 600;
        }

        .hero p {
            margin-top: 10px;
            font-size: 20px;
        }

        .search-box {
            margin-top: 30px;
            display: flex;
            width: 60%;
            background: #fff;
            border-radius: 10px;
            overflow: hidden;
        }

        .search-box input {
            flex: 1;
            border: none;
            padding: 15px;
            font-size: 16px;
            outline: none;
        }

        .search-box button {
            background: #e23744;
            color: #fff;
            border: none;
            padding: 0 25px;
            cursor: pointer;
            font-size: 16px;
        }

        /* SECTIONS */
        .section {
            padding: 60px;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .card img {
            width: 100%;
            height: 180px;
            object-fit: cover;
        }

        .card-content {
            padding: 20px;
        }

        .card-content h3 {
            margin-bottom: 8px;
        }

        /* FOOTER */
        footer {
            background: #111;
            color: #ccc;
            padding: 40px 60px;
        }

        footer .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 30px;
        }

        footer h4 {
            color: #fff;
            margin-bottom: 15px;
        }

        footer a {
            display: block;
            color: #ccc;
            text-decoration: none;
            margin-bottom: 8px;
        }

        footer p {
            margin-top: 30px;
            text-align: center;
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>

<!-- HEADER -->
<header class="header">
    <h2>Zomato</h2>

    <nav>
        @if(session()->has('customer_id'))
            <div class="user-menu">
                <span>Welcome 👋</span>

                <div class="dropdown">
                    <a href="{{ route('customer.profile') }}">My Profile</a>
                    <a href="#">My Orders</a>
                    <a href="{{ route('customer.orders') }}">Order History</a>
                    <a href="{{ route('deliveryboys.create') }}">Add Boys</a>
                    <a href="{{ route('deliveryboys.index') }}">Delivery Boys List</a>
                    <hr>
                    <a href="{{ route('customer.logout') }}" class="logout">Logout</a>
                </div>
            </div>
        @else
            <a href="{{ route('customer.login') }}">Login</a>
            <a href="{{ route('customer.register') }}">Sign Up</a>
        @endif
    </nav>
</header>


<!-- HERO -->
<section class="hero">
    <h1>Discover the best Groceries</h1>
    <p>Find Shops, near you</p>

    <div class="search-box">
        <input type="text" placeholder="Search for restaurant, cuisine or dish">
        <button>Search</button>
    </div>
</section>

<!-- COLLECTION SECTION -->
<section class="section">
    <h2 style="margin-bottom: 30px;">Groceries</h2>

    <div class="cards">
        @foreach($productCategory as $category)
            <div class="card">
                <a href="{{route('category.product',$category->id)}}">
                <img src="{{ asset('storage/'.$category->image) }}" alt="{{ $category->name }}">
                </a>
                <div class="card-content">
                    <h3>{{ $category->name }}</h3>
                    <p>{{ $category->description ?? 'Fresh groceries available' }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>
<<!--shop-->
<section class="section">
    <h2 style="margin-bottom: 30px;">Shops Near You</h2>

    <div class="cards">
        @foreach($Shop as $shop)
            <div class="card">
                <a href="#">
                <img src="{{ asset('storage/'.$shop->image) }}" alt="{{ $shop->shop_name }}">
                </a>
                <div class="card-content">
                    <h3>{{ $shop->shop_name }}</h3>
                    <p>{{ $shop->address }}</p>
                </div>
            </div>
        @endforeach
    </div>
</section>


<!-- FOOTER -->
<footer>
    <div class="footer-grid">
        <div>
            <h4>About Zomato</h4>
            <a href="#">Who We Are</a>
            <a href="#">Careers</a>
            <a href="#">Blog</a>
        </div>

        <div>
            <h4>For Restaurants</h4>
            <a href="#">Partner With Us</a>
            <a href="#">Apps For You</a>
        </div>

        <div>
            <h4>Learn More</h4>
            <a href="#">Privacy</a>
            <a href="#">Security</a>
            <a href="#">Terms</a>
        </div>
    </div>

    <p>© 2026 Zomato Clone. All rights reserved.</p>
</footer>

</body>
</html>
