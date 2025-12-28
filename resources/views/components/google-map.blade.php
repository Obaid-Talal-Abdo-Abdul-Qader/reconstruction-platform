@props([
    'latitude' => null,
    'longitude' => null,
    'zoom' => 15,
    'markerTitle' => 'موقع المشروع',
    'height' => '400px',
    'width' => '100%'
])

@push('styles')
<style>
    #map {
        height: {{ $height }};
        width: {{ $width }};
        border-radius: 8px;
    }
</style>
@endpush

@push('scripts')
<script src="https://maps.googleapis.com/maps/api/js?key={{ config('services.google.maps.api_key') }}&callback=initMap" async defer></script>
<script>
    let map;
    let marker;

    function initMap() {
        const location = {
            lat: {{ $latitude ?? '24.7136' }},
            lng: {{ $longitude ?? '46.6753' }}
        };

        map = new google.maps.Map(document.getElementById("map"), {
            zoom: {{ $zoom }},
            center: location,
            mapTypeControl: true,
            streetViewControl: false,
            fullscreenControl: true,
            zoomControl: true,
        });

        marker = new google.maps.Marker({
            position: location,
            map: map,
            title: "{{ $markerTitle }}",
            animation: google.maps.Animation.DROP
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        if (typeof google === 'undefined') {
            console.error('Google Maps API failed to load');
        }
    });
</script>
@endpush

<div id="map"></div>
