<div
    x-data="zoneMap(@entangle('state.polygon'))"
    x-init="initMap()"
    class="w-full"
>
    <div id="map" style="height: 450px;" class="rounded-lg border"></div>
</div>

<script
    src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps_key') }}&libraries=drawing"
    async defer>
</script>

<script>
function zoneMap(polygonState) {
    return {
        map: null,
        drawingManager: null,
        polygon: null, 

        initMap() {
            this.map = new google.maps.Map(document.getElementById("map"), {
                center: { lat: 18.5204, lng: 73.8567 }, // Pune
                zoom: 12,
            });

            this.drawingManager = new google.maps.drawing.DrawingManager({
                drawingControl: true,
                drawingControlOptions: {
                    drawingModes: ['polygon'],
                },
                polygonOptions: {
                    editable: true,
                    fillColor: '#ff0000',
                    fillOpacity: 0.35,
                    strokeWeight: 2,
                }
            });

            this.drawingManager.setMap(this.map);

            google.maps.event.addListener(
                this.drawingManager,
                'overlaycomplete',
                (event) => {
                    if (this.polygon) {
                        this.polygon.setMap(null);
                    }

                    this.polygon = event.overlay;

                    const coords = this.polygon.getPath().getArray().map(p => ({
                        lat: p.lat(),
                        lng: p.lng(),
                    }));

                    polygonState = JSON.stringify(coords);
                }
            );
        }
    }
}
</script>
