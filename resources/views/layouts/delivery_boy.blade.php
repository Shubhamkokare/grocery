<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Delivery Doy Dashboard')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

    {{-- Navbar --}}
    @include('partials.delivery_boy-navbar')

    <div class="flex">
        {{-- Sidebar --}}
        @include('partials.delivery_boy-sidebar')
       {{-- Page Content --}}
<main class="pt-24 w-full px-4 md:px-8">
    @yield('content')
</main>


        
    </div>

</body>
</html>
