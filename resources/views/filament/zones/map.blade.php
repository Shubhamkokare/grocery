<div class="w-full" wire:ignore>
    <div id="map" style="height: 400px;"></div>
</div>

<script
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&libraries=drawing&callback=initMap"
    async defer>
</script>

<script>
let map, drawingManager;

function initMap() {
    map = new google.maps.Map(document.getElementById("map"), {
        center: { lat: 18.5204, lng: 73.8567 },
        zoom: 12,
    });

    drawingManager = new google.maps.drawing.DrawingManager({
        drawingMode: google.maps.drawing.OverlayType.POLYGON,
        drawingControl: true,
        drawingControlOptions: { drawingModes: ["polygon"] },
    });

    drawingManager.setMap(map);

    google.maps.event.addListener(drawingManager, "overlaycomplete", function (event) {
        const path = event.overlay.getPath().getArray().map(p => ({
            lat: p.lat(),
            lng: p.lng(),
        }));
        @this.set('data.polygon', JSON.stringify(path));

        Livewire.dispatch('setPolygon', {
            polygon: JSON.stringify(path)
        });
    });
}
</script>
