@extends('layouts.vendor')

@section('title', 'Add Product')

@section('content')
<div class="max-w-xl mx-auto bg-white p-8 rounded-xl shadow-md">
    <h2 class="text-2xl font-bold mb-6">🧑 Update Profile</h2>

    @if(session('success'))
        <div class="bg-green-100 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('vendor.profile.update') }}" method="POST">
        @csrf

        <label class="block mb-1">Name</label>
        <input type="text" name="name" value="{{ $vendor->name }}"
               class="w-full p-3 border rounded mb-4">

        <label class="block mb-1">Email</label>
        <input type="email" name="email" value="{{ $vendor->email }}"
               class="w-full p-3 border rounded mb-4">

        <label class="block mb-1">Phone</label>
        <input type="text" name="phone" value="{{ $vendor->phone }}"
               class="w-full p-3 border rounded mb-6">

        <button class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700">
            Update Profile
        </button>
    </form>
</div>

</main>
</body>
</html>
@endsection
