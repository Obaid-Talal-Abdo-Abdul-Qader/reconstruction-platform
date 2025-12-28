@extends('layouts.app')

@section('title', $institution->display_name)
@section('page-title', $institution->display_name)

@section('content')
    <div class="container py-5">
        <div class="row">
            <!-- المعلومات الأساسية -->
            <div class="col-md-4 mb-4">
                <div class="card">
                    <div class="card-body text-center">
                        <!-- صورة المؤسسة -->
                        <div class="mb-4">
                            <img src="{{ $institution->avatar_url }}" alt="{{ $institution->display_name }}"
                                class="rounded-circle"
                                style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #667eea;">
                        </div>

                        <!-- اسم المؤسسة -->
                        <h4 class="card-title">{{ $institution->display_name }}</h4>

                        <!-- نوع المؤسسة -->
                        <div class="mb-3">
                            <span class="badge bg-info">
                                <i class="fas fa-tag me-1"></i>
                                {{ $institution->institution_type_name ?? 'غير محدد' }}
                            </span>

                            @if($institution->institution_verified)
                                <span class="badge bg-success">
                                    <i class="fas fa-check-circle me-1"></i> موثقة
                                </span>
                            @endif
                        </div>

                        <!-- تقييم المؤسسة -->
                        <div class="mb-3">
                            @php
                                $rating = $institution->average_rating ?? 0;
                                $fullStars = floor($rating);
                                $hasHalfStar = $rating - $fullStars >= 0.5;
                            @endphp

                            <div class="rating mb-2">
                                @for($i = 1; $i <= 5; $i++)
                                    @if($i <= $fullStars)
                                        <i class="fas fa-star text-warning"></i>
                                    @elseif($hasHalfStar && $i == $fullStars + 1)
                                        <i class="fas fa-star-half-alt text-warning"></i>
                                    @else
                                        <i class="far fa-star text-warning"></i>
                                    @endif
                                @endfor
                                <span class="text-muted">({{ number_format($rating, 1) }})</span>
                            </div>
                        </div>

                        <!-- معلومات الاتصال -->
                        <div class="text-start">
                            @if($institution->phone)
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-phone text-primary me-2"></i>
                                    <span>{{ $institution->phone }}</span>
                                </div>
                            @endif

                            @if($institution->email)
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-envelope text-primary me-2"></i>
                                    <span>{{ $institution->email }}</span>
                                </div>
                            @endif

                            @if($institution->address)
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                    <span>{{ $institution->address }}</span>
                                </div>
                            @endif

                            @if($institution->website)
                                <div class="d-flex align-items-center mb-2">
                                    <i class="fas fa-globe text-primary me-2"></i>
                                    <a href="{{ $institution->website }}" target="_blank">الموقع الإلكتروني</a>
                                </div>
                            @endif
                        </div>

                        <!-- أزرار التواصل -->
                        <div class="mt-4">
                            @if($institution->website)
                                <a href="{{ $institution->website }}" target="_blank"
                                    class="btn btn-outline-primary btn-sm me-2">
                                    <i class="fas fa-external-link-alt"></i>
                                </a>
                            @endif

                            <button class="btn btn-primary btn-sm" onclick="contactInstitution()">
                                <i class="fas fa-envelope me-1"></i> تواصل معنا
                            </button>
                        </div>
                    </div>
                </div>

                <!-- إحصائيات -->
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="mb-0">إحصائيات المؤسسة</h6>
                    </div>
                    <div class="card-body">
                        <div class="row text-center">
                            <div class="col-6 mb-3">
                                <div class="p-2 bg-light rounded">
                                    <h5 class="mb-0">{{ $institution->projects_count ?? 0 }}</h5>
                                    <small class="text-muted">المشاريع</small>
                                </div>
                            </div>
                            <div class="col-6 mb-3">
                                <div class="p-2 bg-light rounded">
                                    <h5 class="mb-0">{{ $institution->active_projects_count ?? 0 }}</h5>
                                    <small class="text-muted">نشطة</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <h5 class="mb-0">{{ $institution->completed_projects_count ?? 0 }}</h5>
                                    <small class="text-muted">مكتملة</small>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="p-2 bg-light rounded">
                                    <h5 class="mb-0">0</h5>
                                    <small class="text-muted">متطوع</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- المحتوى الرئيسي -->
            <div class="col-md-8">
                <!-- نبذة عن المؤسسة -->
                @if($institution->bio)
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0">نبذة عن المؤسسة</h5>
                        </div>
                        <div class="card-body">
                            <p>{{ $institution->bio }}</p>
                        </div>
                    </div>
                @endif

                <!-- مشاريع المؤسسة -->
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">مشاريع المؤسسة</h5>
                        <span class="badge bg-primary">{{ $projects->total() }} مشروع</span>
                    </div>
                    <div class="card-body">
                        @if($projects->count() > 0)
                            <div class="row">
                                @foreach($projects as $project)
                                    <div class="col-md-6 mb-4">
                                        <div class="card h-100">
                                            @if($project->images->count() > 0)
                                                <img src="{{ Storage::url($project->images->first()->image_path) }}"
                                                    class="card-img-top" alt="{{ $project->title }}"
                                                    style="height: 150px; object-fit: cover;">
                                            @endif
                                            <div class="card-body">
                                                <h6 class="card-title">
                                                    <a href="{{ route('projects.show', $project->slug) }}">
                                                        {{ Str::limit($project->title, 40) }}
                                                    </a>
                                                </h6>
                                                <div class="d-flex justify-content-between mb-2">
                                                    <small class="text-muted">{{ $project->city }}</small>
                                                    <small class="text-muted">{{ $project->progress }}%</small>
                                                </div>
                                                <div class="progress mb-2" style="height: 5px;">
                                                    <div class="progress-bar" style="width: {{ $project->progress }}%"></div>
                                                </div>
                                                <small class="text-muted">{{ $project->created_at->diffForHumans() }}</small>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <!-- الترقيم -->
                            @if($projects->hasPages())
                                <div class="mt-4">
                                    {{ $projects->links() }}
                                </div>
                            @endif
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                                <p class="text-muted">لا توجد مشاريع لهذه المؤسسة بعد</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        function contactInstitution() {
            alert('سيتم إضافة نموذج التواصل قريباً');
            // يمكنك إضافة نموذج تواصل هنا
        }
    </script>
@endpush