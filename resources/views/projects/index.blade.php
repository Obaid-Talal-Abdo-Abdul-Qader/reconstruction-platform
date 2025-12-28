@extends('layouts.app')

@section('title', 'مشاريع إعادة الإعمار')
@section('page-title', 'مشاريع إعادة الإعمار')

@section('content')
    <div class="row">
        <!-- جانب التصفية -->
        <div class="col-md-3">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-filter"></i> تصفية المشاريع
                    </h3>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('projects.index') }}" id="filter-form">
                        <div class="mb-3">
                            <label class="form-label">نوع المشروع</label>
                            <select name="type" class="form-control">
                                <option value="">جميع الأنواع</option>
                                <option value="school" {{ request('type') == 'school' ? 'selected' : '' }}>🏫 مدرسة</option>
                                <option value="house" {{ request('type') == 'house' ? 'selected' : '' }}>🏠 بيت</option>
                                <option value="road" {{ request('type') == 'road' ? 'selected' : '' }}>🛣️ طريق</option>
                                <option value="hospital" {{ request('type') == 'hospital' ? 'selected' : '' }}>🏥 مستشفى
                                </option>
                                <option value="mosque" {{ request('type') == 'mosque' ? 'selected' : '' }}>🕌 مسجد</option>
                                <option value="water" {{ request('type') == 'water' ? 'selected' : '' }}>💧 مشروع مياه
                                </option>
                                <option value="other" {{ request('type') == 'other' ? 'selected' : '' }}>📦 أخرى</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">المدينة/المنطقة</label>
                            <input type="text" name="city" class="form-control" value="{{ request('city') }}"
                                placeholder="اكتب اسم المدينة">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">حالة المشروع</label>
                            <select name="status" class="form-control">
                                <option value="">جميع الحالات</option>
                                <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>🟢 نشط</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>🔵 مكتمل
                                </option>
                                <option value="paused" {{ request('status') == 'paused' ? 'selected' : '' }}>🟡 متوقف</option>
                                <option value="planning" {{ request('status') == 'planning' ? 'selected' : '' }}>🟣 قيد
                                    التخطيط</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">نسبة الإنجاز</label>
                            <select name="progress_range" class="form-control">
                                <option value="">الكل</option>
                                <option value="0-25" {{ request('progress_range') == '0-25' ? 'selected' : '' }}>🔴 0% - 25%
                                    (في البداية)</option>
                                <option value="26-50" {{ request('progress_range') == '26-50' ? 'selected' : '' }}>🟠 26% -
                                    50% (جاري التنفيذ)</option>
                                <option value="51-75" {{ request('progress_range') == '51-75' ? 'selected' : '' }}>🟡 51% -
                                    75% (متقدم)</option>
                                <option value="76-100" {{ request('progress_range') == '76-100' ? 'selected' : '' }}>🟢 76% -
                                    100% (قرب الانتهاء)</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">الترتيب حسب</label>
                            <select name="sort" class="form-control">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>الأحدث</option>
                                <option value="oldest" {{ request('sort') == 'oldest' ? 'selected' : '' }}>الأقدم</option>
                                <option value="progress_desc" {{ request('sort') == 'progress_desc' ? 'selected' : '' }}>
                                    الأعلى إنجازاً</option>
                                <option value="progress_asc" {{ request('sort') == 'progress_asc' ? 'selected' : '' }}>الأقل
                                    إنجازاً</option>
                                <option value="most_donated" {{ request('sort') == 'most_donated' ? 'selected' : '' }}>الأكثر
                                    تبرعاً</option>
                                <option value="most_volunteers" {{ request('sort') == 'most_volunteers' ? 'selected' : '' }}>
                                    الأكثر متطوعين</option>
                            </select>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> تطبيق التصفية
                            </button>
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-undo"></i> إعادة الضبط
                            </a>
                        </div>
                    </form>
                </div>
                <div class="card-footer text-center">
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i> يعرض {{ $projects->total() }} مشروع
                    </small>
                </div>
            </div>

            <!-- إحصائيات سريعة -->
            <div class="card mt-3">
                <div class="card-header">
                    <h6 class="card-title mb-0"><i class="fas fa-chart-bar"></i> إحصائيات سريعة</h6>
                </div>
                <div class="card-body p-0">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            المشاريع النشطة
                            <span class="badge bg-success rounded-pill">{{ $stats['active_projects'] ?? 0 }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            المشاريع المكتملة
                            <span class="badge bg-info rounded-pill">{{ $stats['completed_projects'] ?? 0 }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            إجمالي التبرعات
                            <span class="badge bg-warning rounded-pill">{{ number_format($stats['total_donations'] ?? 0) }}
                                ر.س</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            إجمالي المتطوعين
                            <span class="badge bg-primary rounded-pill">{{ $stats['total_volunteers'] ?? 0 }}</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- قائمة المشاريع -->
        <div class="col-md-9">
            <!-- شريط الإجراءات -->
            <div class="card mb-4">
                <div class="card-body py-2">
                    <div class="row align-items-center">
                        <div class="col-md-6">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="ابحث عن مشروع..." id="search-input">
                                <button class="btn btn-outline-primary" type="button" id="search-btn">
                                    <i class="fas fa-search"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-md-6 text-end">
                            <div class="btn-group" role="group">
                                <button type="button" class="btn btn-outline-secondary active" id="grid-view">
                                    <i class="fas fa-th-large"></i>
                                </button>
                                <button type="button" class="btn btn-outline-secondary" id="list-view">
                                    <i class="fas fa-list"></i>
                                </button>
                            </div>
                            @can('create', App\Models\Project::class)
                                <a href="{{ route('projects.create') }}" class="btn btn-success ms-2">
                                    <i class="fas fa-plus"></i> إضافة مشروع جديد
                                </a>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>

            <!-- عرض المشاريع -->
            <div id="projects-grid" class="row">
                @forelse($projects as $project)
                        <div class="col-md-6 col-lg-4 mb-4">
                            <div class="card h-100 project-card shadow-sm">
                                <!-- شارة حالة المشروع -->
                                <div class="position-absolute top-0 start-0 m-2">
                                    @if($project->status == 'completed')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle"></i> مكتمل
                                        </span>
                                    @elseif($project->status == 'active')
                                        <span class="badge bg-primary">
                                            <i class="fas fa-play-circle"></i> نشط
                                        </span>
                                    @elseif($project->status == 'paused')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-pause-circle"></i> متوقف
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-clock"></i> قيد التخطيط
                                        </span>
                                    @endif
                                </div>

                                <!-- صورة المشروع -->
                                <div class="project-image-container">
                                    @if($project->images->count() > 0)
                                        <img src="{{ Storage::url($project->images->first()->image_path) }}"
                                            class="card-img-top project-image" alt="{{ $project->title }}" loading="lazy"
                                            onerror="this.src='{{ asset('images/default-project.jpg') }}'">
                                    @else
                                        <div class="card-img-top project-image-placeholder">
                                            <i class="fas fa-project-diagram fa-4x"></i>
                                            <p class="mt-2">لا توجد صورة</p>
                                        </div>
                                    @endif

                                    <!-- شارة النسبة -->
                                    <div class="progress-badge">
                                        <span class="badge rounded-circle bg-info">
                                            {{ $project->completion_percentage }}%
                                        </span>
                                    </div>
                                </div>

                                <!-- محتوى البطاقة -->
                                <div class="card-body">
                                    <h5 class="card-title mb-2">
                                        <a href="{{ route('projects.show', $project->slug) }}"
                                            class="text-decoration-none text-dark">
                                            {{ Str::limit($project->title, 50) }}
                                        </a>
                                    </h5>

                                    <div class="project-meta mb-3">
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-map-marker-alt text-muted me-2"></i>
                                            <small class="text-muted">{{ $project->city }} - {{ $project->address }}</small>
                                        </div>
                                        <div class="d-flex align-items-center mb-1">
                                            <i class="fas fa-building text-muted me-2"></i>
                                            <small class="text-muted">{{ $project->institution->name ?? 'غير محدد' }}</small>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-alt text-muted me-2"></i>
                                            <small class="text-muted">
                                                {{ $project->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>

                                    <!-- شريط التقدم -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">نسبة الإنجاز</small>
                                            <small class="text-muted">{{ $project->completion_percentage }}%</small>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar
                                                            @if($project->completion_percentage >= 75) bg-success
                                                            @elseif($project->completion_percentage >= 50) bg-info
                                                            @elseif($project->completion_percentage >= 25) bg-warning
                                                            @else bg-danger @endif"
                                                style="width: {{ $project->completion_percentage }}%" role="progressbar">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- المؤشرات -->
                                    <div class="project-indicators d-flex justify-content-between">
                                        <div class="text-center">
                                            <i class="fas fa-donate text-primary"></i>
                                            <small class="d-block">{{ $project->donations_count ?? 0 }} تبرع</small>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-hands-helping text-success"></i>
                                            <small class="d-block">{{ $project->volunteers_count ?? 0 }} متطوع</small>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-star text-warning"></i>
                                            <small class="d-block">{{ number_format($project->average_rating ?? 0, 1) }}</small>
                                        </div>
                                        <div class="text-center">
                                            <i class="fas fa-eye text-info"></i>
                                            <small class="d-block">{{ $project->views_count ?? 0 }}</small>
                                        </div>
                                    </div>
                                </div>

                                <!-- تذييل البطاقة -->
                                <div class="card-footer bg-transparent">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <span class="badge bg-light text-dark">
                                            <i class="fas fa-{{ $project->project_type == 'school' ? 'graduation-cap' :
                    ($project->project_type == 'hospital' ? 'hospital' :
                        ($project->project_type == 'road' ? 'road' : 'home')) }}"></i>
                                            {{ $project->project_type == 'school' ? 'مدرسة' :
                    ($project->project_type == 'hospital' ? 'مستشفى' :
                        ($project->project_type == 'road' ? 'طريق' :
                            ($project->project_type == 'house' ? 'بيت' : $project->project_type))) }}
                                        </span>
                                        <div class="btn-group">
                                            <a href="{{ route('projects.show', $project->slug) }}"
                                                class="btn btn-sm btn-outline-primary">
                                                التفاصيل <i class="fas fa-arrow-left ms-1"></i>
                                            </a>
                                            @if($project->canDonate() && Auth::check())
                                                <a href="{{ route('donate.store', $project->slug) }}"
                                                    class="btn btn-sm btn-success ms-1">
                                                    <i class="fas fa-hand-holding-usd"></i>
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                @empty
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body text-center py-5">
                                <i class="fas fa-inbox fa-4x text-muted mb-3"></i>
                                <h4 class="text-muted">لا توجد مشاريع لعرضها</h4>
                                <p class="text-muted">لم يتم العثور على مشاريع تطابق معايير البحث</p>
                                @can('create', App\Models\Project::class)
                                    <a href="{{ route('projects.create') }}" class="btn btn-primary mt-2">
                                        <i class="fas fa-plus"></i> كن أول من يضيف مشروع
                                    </a>
                                @endcan
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- الترقيم -->
            @if($projects->hasPages())
                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <div class="d-flex justify-content-center">
                                    {{ $projects->links() }}
                                </div>
                                <div class="text-center mt-2">
                                    <small class="text-muted">
                                        عرض {{ $projects->firstItem() ?? 0 }} - {{ $projects->lastItem() ?? 0 }} من أصل
                                        {{ $projects->total() }} مشروع
                                    </small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .project-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #e9ecef;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .project-image-container {
            position: relative;
            height: 200px;
            overflow: hidden;
        }

        .project-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .project-card:hover .project-image {
            transform: scale(1.05);
        }

        .project-image-placeholder {
            height: 100%;
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #6c757d;
        }

        .progress-badge {
            position: absolute;
            top: 10px;
            right: 10px;
        }

        .progress-badge .badge {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            border: 3px solid white;
        }

        .project-meta small {
            font-size: 0.8rem;
        }

        .project-indicators {
            padding: 10px 0;
            border-top: 1px solid #f1f1f1;
            border-bottom: 1px solid #f1f1f1;
            margin: 10px 0;
        }

        .project-indicators i {
            font-size: 1.2rem;
            margin-bottom: 5px;
        }

        .project-indicators small {
            font-size: 0.75rem;
            color: #6c757d;
        }

        /* عرض القائمة */
        .list-view .col-md-6.col-lg-4 {
            flex: 0 0 100%;
            max-width: 100%;
        }

        .list-view .project-card {
            flex-direction: row;
        }

        .list-view .project-image-container {
            width: 200px;
            height: 200px;
        }

        .list-view .card-body {
            flex: 1;
        }

        @media (max-width: 768px) {
            .project-image-container {
                height: 180px;
            }

            .list-view .project-card {
                flex-direction: column;
            }

            .list-view .project-image-container {
                width: 100%;
                height: 180px;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // تبديل العرض بين الشبكة والقائمة
            const gridViewBtn = document.getElementById('grid-view');
            const listViewBtn = document.getElementById('list-view');
            const projectsGrid = document.getElementById('projects-grid');

            gridViewBtn.addEventListener('click', function () {
                projectsGrid.classList.remove('list-view');
                gridViewBtn.classList.add('active');
                listViewBtn.classList.remove('active');
                localStorage.setItem('projectViewMode', 'grid');
            });

            listViewBtn.addEventListener('click', function () {
                projectsGrid.classList.add('list-view');
                listViewBtn.classList.add('active');
                gridViewBtn.classList.remove('active');
                localStorage.setItem('projectViewMode', 'list');
            });

            // استعادة وضع العرض المحفوظ
            const savedViewMode = localStorage.getItem('projectViewMode');
            if (savedViewMode === 'list') {
                listViewBtn.click();
            }

            // البحث المباشر
            const searchInput = document.getElementById('search-input');
            const searchBtn = document.getElementById('search-btn');

            function performSearch() {
                const searchTerm = searchInput.value.trim();
                if (searchTerm) {
                    const url = new URL(window.location.href);
                    url.searchParams.set('search', searchTerm);
                    window.location.href = url.toString();
                }
            }

            searchBtn.addEventListener('click', performSearch);
            searchInput.addEventListener('keypress', function (e) {
                if (e.key === 'Enter') {
                    performSearch();
                }
            });

            // فلترة تلقائية عند تغيير بعض الخيارات
            const autoFilterSelects = document.querySelectorAll('#filter-form select[name="sort"]');
            autoFilterSelects.forEach(select => {
                select.addEventListener('change', function () {
                    document.getElementById('filter-form').submit();
                });
            });

            // إظهار رسالة التحميل عند التقديم
            document.getElementById('filter-form').addEventListener('submit', function () {
                const submitBtn = this.querySelector('button[type="submit"]');
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري التطبيق...';
                submitBtn.disabled = true;
            });

            // تأكيد الحذف للمشاريع (إذا كانت هناك أزرار حذف)
            document.querySelectorAll('.delete-project-btn').forEach(button => {
                button.addEventListener('click', function (e) {
                    if (!confirm('هل أنت متأكد من حذف هذا المشروع؟ هذا الإجراء لا يمكن التراجع عنه.')) {
                        e.preventDefault();
                    }
                });
            });
        });
    </script>
@endpush