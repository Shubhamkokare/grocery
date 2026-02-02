<!-- NAVBAR -->
<nav
    class="
        fixed top-0 left-0 right-0
        h-24
        bg-white
        shadow-lg
        px-6
        flex justify-between items-center
        z-50
    "
>
    <h1 class="text-2xl font-bold text-indigo-600 capitalize">
        {{ is_numeric(last(Request::segments()))
            ? str_replace('-', ' ', Request::segment(count(Request::segments()) - 1))
            : str_replace('-', ' ', last(Request::segments())) }}
    </h1>

    <div class="flex items-center gap-4">
        <a href="{{ route('vendor.profile') }}"
           class="flex items-center gap-2 px-4 py-2 rounded-lg hover:bg-indigo-100">
            <span class="font-semibold text-indigo-600">
                {{ $deliveryBoy->name }}
            </span>
        </a>

        <a href="{{ route('vendor.logout') }}"
           class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600">
            Logout
        </a>
    </div>
</nav>
