<!-- MOBILE MENU BUTTON -->
<button
    id="menuBtn"
    onclick="toggleSidebar()"
    class="md:hidden fixed top-24 left-4 z-50 bg-indigo-600 text-white px-3 py-2 rounded-lg shadow"
>
    ☰
</button>

<!-- SIDEBAR -->
<aside
    id="sidebar"
    class="
        fixed md:fixed
        top-24 left-0
        w-64
        h-[calc(100vh-6rem)]
        bg-[#2299dd] text-white
        shadow-lg p-6
        transform -translate-x-full md:translate-x-0
        transition-transform duration-300 ease-in-out
        z-40
    "
>
    <ul class="space-y-3">

        <li>
            <a href="{{ route('vendor.dashboard') }}"
               class="block px-4 py-2 rounded-lg hover:bg-white/20">
                Dashboard
            </a>
        </li>

        <li>
            <a href="{{ route('product.list') }}"
               class="block px-4 py-2 rounded-lg hover:bg-white/20">
                My Products
            </a>
        </li>

        <li>
            <a href="{{ route('show.product') }}"
               class="block px-4 py-2 rounded-lg hover:bg-white/20">
                Add Product
            </a>
        </li>

        <li>
            <a href="{{ route('vendor.profile') }}"
               class="block px-4 py-2 rounded-lg hover:bg-white/20">
                Update Profile
            </a>
        </li>

        <li>
            <a href="{{ route('vendor.Account') }}"
               class="block px-4 py-2 rounded-lg hover:bg-white/20">
                My Account
            </a>
        </li>

        <li>
            <a href="{{ route('vendor.sale') }}"
               class="block px-4 py-2 rounded-lg hover:bg-white/20">
                My Orders
            </a>
        </li>

        <li>
            <a href="{{ route('vendor.logout') }}"
               class="block px-4 py-2 rounded-lg hover:bg-red-500/30">
                Logout
            </a>
        </li>

    </ul>
</aside>

<!-- OVERLAY (mobile only) -->
<div
    id="sidebarOverlay"
    onclick="toggleSidebar()"
    class="fixed top-24 inset-x-0 bottom-0 bg-black bg-opacity-40 hidden z-30 md:hidden"
></div>

<!-- PAGE CONTENT WRAPPER -->
<div class="md:ml-64 pt-24 px-4">
    <!-- Your page content here -->
</div>

<!-- JS -->
<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        const button = document.getElementById('menuBtn');

        const isOpen = !sidebar.classList.contains('-translate-x-full');

        sidebar.classList.toggle('-translate-x-full');
        overlay.classList.toggle('hidden');

        // Hide menu button when sidebar is open
        if (!isOpen) {
            button.classList.add('hidden');
        } else {
            button.classList.remove('hidden');
        }
    }
</script>
