@php
    $points = json_decode($getState(), true) ?? [];
    $mapId = 'map_' . uniqid();
@endphp

@if(count($points))
    <div id="{{ $mapId }}"
         style="height: 400px; width: 100%; border-radius: 12px;">
    </div>

    <script>
        window.initZoneMap{{ $mapId }} = function () {
            const points = @json($points);

            const map = new google.maps.Map(document.getElementById('{{ $mapId }}'), {
                zoom: 13,
                center: points[0],
            });

            const polygon = new google.maps.Polygon({
                paths: points,
                strokeColor: '#2563eb',
                strokeOpacity: 0.8,
                strokeWeight: 2,
                fillColor: '#3b82f6',
                fillOpacity: 0.35,
            });

            polygon.setMap(map);

            const bounds = new google.maps.LatLngBounds();
            points.forEach(p => bounds.extend(p));
            map.fitBounds(bounds);
        };
    </script>

    <script
        src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&callback=initZoneMap{{ $mapId }}"
        async
        defer
    ></script>
@else
    <p class="text-gray-500">No zone coordinates available.</p>
@endif
