<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />

  <title>
    {{ ucwords(str_replace('-', ' ',
        is_numeric(last(Request::segments()))
        ? Request::segment(count(Request::segments()) - 1)
        : last(Request::segments())
    )) }}
  </title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    body { overflow-x: hidden; }

    .header-fixed {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      height: 64px;
      z-index: 50;
    }

    .sidebar-fixed {
      position: fixed;
      top: 64px;
      left: 0;
      width: 16rem; /* w-64 */
      height: calc(100vh - 64px);
      overflow-y: auto;
      background: white;
      border-right: 1px solid #e5e7eb;
    }

    .main-content {
      margin-left: 16rem; /* w-64 */
      margin-top: 64px;
      padding: 2.5rem;
    }
  </style>
</head>

<body class="bg-gray-100">

<!-- HEADER -->
<nav class="header-fixed bg-white shadow px-6 flex justify-between items-center">
  <h1 class="text-2xl font-bold text-indigo-600 capitalize">
    {{ is_numeric(last(Request::segments())) 
        ? str_replace('-', ' ', Request::segment(count(Request::segments()) - 1)) 
        : str_replace('-', ' ', last(Request::segments())) }}
  </h1>

  <div class="flex gap-3 items-center">
    <a href="{{ route('vendor.profile') }}" class="px-3 py-2 bg-indigo-100 rounded text-indigo-600">
      👤 {{ $vendor->name }}
    </a>
    <a href="{{ route('vendor.logout') }}" class="btn btn-danger btn-sm">Logout</a>
  </div>
</nav>

<!-- SIDEBAR -->
<aside class="sidebar-fixed p-6">
  <h2 class="text-lg font-bold mb-6">Menu</h2>
  <ul class="space-y-2">
    <li><a href="{{ route('vendor.dashboard') }}" class="block px-4 py-2 rounded hover:bg-indigo-100">📊 Dashboard</a></li>
    <li><a href="{{ route('vendor.properties') }}" class="block px-4 py-2 rounded hover:bg-indigo-100">🏠 My Properties</a></li>
    <li><a href="{{ route('vendor.property.add') }}" class="block px-4 py-2 rounded hover:bg-indigo-100">➕ Add Property</a></li>
    <li><a href="{{ route('vendor.profile') }}" class="block px-4 py-2 rounded hover:bg-indigo-100">🧑 Profile</a></li>
    <li><a href="{{ route('vendor.history') }}" class="block px-4 py-2 rounded hover:bg-indigo-100 ">🚪 History</a></li>
    <li><a href="{{ route('vendor.logout') }}" class="block px-4 py-2 rounded hover:bg-red-100 text-red-600">🚪 Logout</a></li>
  </ul>
</aside>

<!-- MAIN CONTENT START -->
<main class="main-content">
