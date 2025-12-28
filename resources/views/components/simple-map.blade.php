@props([
    'latitude' => null,
    'longitude' => null,
    'location' => null,
    'height' => '300px'
])

<div class="card">
    <div class="card-header">
        <h3 class="card-title">موقع المشروع</h3>
    </div>
    <div class="card-body p-0">
        @if($latitude && $longitude)
        <div class="embed-responsive embed-responsive-16by9">
            <iframe
                src="https://maps.google.com/maps?q={{ $latitude }},{{ $longitude }}&z=15&output=embed"
                class="embed-responsive-item"
                style="border:0;"
                allowfullscreen
                loading="lazy">
            </iframe>
        </div>
        <div class="p-3">
            <p class="mb-1"><strong>الإحداثيات:</strong></p>
            <p class="mb-1">خط العرض: {{ $latitude }}</p>
            <p class="mb-0">خط الطول: {{ $longitude }}</p>
        </div>
        @elseif($location)
        <div class="text-center p-4">
            <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
            <h5>الموقع</h5>
            <p class="text-muted">{{ $location }}</p>
        </div>
        @else
        <div class="text-center p-4">
            <i class="fas fa-map-marked-alt fa-3x text-muted mb-3"></i>
            <p>موقع المشروع غير متوفر</p>
        </div>
        @endif
    </div>
</div>
