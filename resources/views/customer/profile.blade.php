<!DOCTYPE html>
<html>
<head>
    <title>Customer Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        #map {
            height: 400px;
            width: 100%;
            border-radius: 10px;
        }
    </style>
</head>

<body class="bg-gray-100">

<div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-xl shadow">
    <h2 class="text-2xl font-bold mb-4">📍 Select Your Location</h2>

    @if(session('success'))
        <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('customer.profile.update') }}">
        @csrf

        <input type="hidden" name="latitude" id="latitude"
               value="{{ $customer->latitude ?? '' }}">

        <input type="hidden" name="longitude" id="longitude"
               value="{{ $customer->longitude ?? '' }}">

        <div id="map"></div>

        <button type="submit"
            class="mt-6 bg-red-500 text-white px-6 py-2 rounded hover:bg-red-600">
            Save Location
        </button>
    </form>
</div>

<script>
let map;
let marker;

function initMap() {

    const defaultLat = parseFloat("{{ $customer->latitude ?? 18.5204 }}");
    const defaultLng = parseFloat("{{ $customer->longitude ?? 73.8567 }}");

    const location = { lat: defaultLat, lng: defaultLng };

    map = new google.maps.Map(document.getElementById("map"), {
        center: location,
        zoom: 15,
    });

    marker = new google.maps.Marker({
        position: location,
        map: map,
        draggable: true,
    });

    // ✅ SET INITIAL VALUES (IMPORTANT)
    document.getElementById("latitude").value = defaultLat;
    document.getElementById("longitude").value = defaultLng;

    map.addListener("click", function (event) {
        updateLocation(event.latLng);
    });

    marker.addListener("dragend", function (event) {
        updateLocation(event.latLng);
    });
}

function updateLocation(latLng) {
    marker.setPosition(latLng);

    document.getElementById("latitude").value = latLng.lat();
    document.getElementById("longitude").value = latLng.lng();
}
</script>

<!-- ✅ LOAD GOOGLE MAPS AFTER -->
<script
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&callback=initMap"
    async defer>
</script>

</body>
</html>
