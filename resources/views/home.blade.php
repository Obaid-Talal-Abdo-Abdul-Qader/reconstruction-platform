@extends('layouts.app')

@section('title', 'منصة إعادة الإعمار المحلي - ساهم في إعادة بناء مجتمعك')

@section('content')

    <!-- ======== Hero Section ======== -->
    <section class="hero-section py-5" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 text-white mb-5 mb-lg-0">
                    <h1 class="display-4 fw-bold mb-4">
                        <i class="fas fa-hands-helping me-3"></i>ساهم في إعادة بناء مجتمعك
                    </h1>
                    <p class="lead mb-4">
                        منصة شفافة لمتابعة مشاريع إعادة الإعمار المحلية. تابع، تبرع، وتطوع لبناء مستقبل أفضل.
                    </p>
                    <div class="d-flex flex-wrap gap-3">
                        @auth
                            <a href="{{ route('projects.index') }}" class="btn btn-light btn-lg px-4 py-3">
                                <i class="fas fa-project-diagram me-2"></i> استعرض المشاريع
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-4 py-3">
                                <i class="fas fa-user-plus me-2"></i> انضم إلينا الآن
                            </a>
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-light btn-lg px-4 py-3">
                                <i class="fas fa-search me-2"></i> استكشف المشاريع
                            </a>
                        @endauth
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="hero-image text-center">
                        <img src="{{ asset('img/hero-illustration.svg') }}" alt="إعادة الإعمار" class="img-fluid"
                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/1995/1995515.png'">
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======== Statistics Section ======== -->
    <section class="stats-section py-5 bg-light">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-project-diagram fa-3x text-primary"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-bold text-primary mb-2">
                            {{ number_format($stats['total_projects']) }}
                        </h3>
                        <p class="stat-label text-muted mb-0">مشروع إعمار</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-donate fa-3x text-success"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-bold text-success mb-2">
                            {{ number_format($stats['total_donations']) }} <small class="fs-6">ر.س</small>
                        </h3>
                        <p class="stat-label text-muted mb-0">إجمالي التبرعات</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-hands-helping fa-3x text-warning"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-bold text-warning mb-2">
                            {{ number_format($stats['total_volunteers']) }}
                        </h3>
                        <p class="stat-label text-muted mb-0">متطوع</p>
                    </div>
                </div>
                <div class="col-md-3 col-sm-6">
                    <div class="stat-card text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="stat-icon mb-3">
                            <i class="fas fa-building fa-3x text-info"></i>
                        </div>
                        <h3 class="stat-number display-6 fw-bold text-info mb-2">
                            {{ number_format($stats['total_institutions']) }}
                        </h3>
                        <p class="stat-label text-muted mb-0">مؤسسة مشاركة</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======== Featured Projects ======== -->
    <section class="featured-projects py-5">
        <div class="container">
            <div class="section-header mb-5">
                <h2 class="section-title text-center fw-bold">
                    <i class="fas fa-star me-2 text-warning"></i>المشاريع المميزة
                </h2>
                <p class="section-subtitle text-center text-muted mb-0">
                    مشاريع تحتاج إلى دعمكم لإكمال عملية إعادة الإعمار
                </p>
            </div>

            <div class="row g-4">
                @forelse($featuredProjects as $project)
                        <div class="col-lg-4 col-md-6">
                            <div class="project-card card h-100 shadow-sm border-0">
                                <div class="project-image position-relative">
                                    @if($project->images->count() > 0)
                                        <img src="{{ Storage::url($project->images->first()->image_path) }}" class="card-img-top"
                                            alt="{{ $project->title }}" style="height: 200px; object-fit: cover;">
                                    @else
                                        <div class="card-img-top bg-secondary d-flex align-items-center justify-content-center"
                                            style="height: 200px;">
                                            <i class="fas fa-project-diagram fa-4x text-white"></i>
                                        </div>
                                    @endif
                                    <div class="project-badge position-absolute top-0 start-0 m-3">
                                        <span class="badge bg-warning">
                                            <i class="fas fa-star me-1"></i> مميز
                                        </span>
                                    </div>
                                </div>

                                <div class="card-body">
                                    <h5 class="card-title">{{ Str::limit($project->title, 50) }}</h5>
                                    <p class="card-text text-muted">
                                        <i class="fas fa-map-marker-alt me-1"></i> {{ $project->city }}
                                    </p>

                                    <!-- Progress Bar -->
                                    <div class="mb-3">
                                        <div class="d-flex justify-content-between mb-1">
                                            <small class="text-muted">نسبة الإنجاز</small>
                                            <small class="text-muted">{{ $project->completion_percentage }}%</small>
                                        </div>
                                        <div class="progress" style="height: 8px;">
                                            <div class="progress-bar bg-success"
                                                style="width: {{ $project->completion_percentage }}%"></div>
                                        </div>
                                    </div>

                                    <div class="project-meta d-flex justify-content-between">
                                        <span class="badge bg-primary">
                                            <i
                                                class="fas fa-{{ $project->project_type == 'school' ? 'graduation-cap' :
                    ($project->project_type == 'hospital' ? 'hospital' :
                        ($project->project_type == 'road' ? 'road' : 'home')) }} me-1"></i>
                                            {{ $project->project_type == 'school' ? 'مدرسة' :
                    ($project->project_type == 'hospital' ? 'مستشفى' :
                        ($project->project_type == 'road' ? 'طريق' : 'بيت')) }}
                                        </span>
                                        <div>
                                            <small class="text-muted me-3">
                                                <i class="fas fa-donate"></i> {{ $project->donations_count }}
                                            </small>
                                            <small class="text-muted">
                                                <i class="fas fa-hands-helping"></i> {{ $project->volunteer_requests_count }}
                                            </small>
                                        </div>
                                    </div>
                                </div>

                                <div class="card-footer bg-transparent">
                                    <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-primary w-100">
                                        <i class="fas fa-eye me-1"></i> عرض التفاصيل
                                    </a>
                                </div>
                            </div>
                        </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i> لا توجد مشاريع مميزة حالياً
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('projects.index') }}" class="btn btn-outline-primary btn-lg">
                    <i class="fas fa-list me-2"></i> عرض جميع المشاريع
                </a>
            </div>
        </div>
    </section>

    <!-- ======== Project Types ======== -->
    <section class="project-types py-5 bg-light">
        <div class="container">
            <div class="section-header mb-5">
                <h2 class="section-title text-center fw-bold">
                    <i class="fas fa-th-large me-2 text-primary"></i>مجالات عملنا
                </h2>
                <p class="section-subtitle text-center text-muted mb-0">
                    نعمل على إعادة إعمار مختلف مرافق المجتمع الحيوية
                </p>
            </div>

            <div class="row g-4">
                @foreach($projectTypes as $type)
                    <div class="col-lg-3 col-md-6">
                        <div class="type-card card text-center h-100 border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="type-icon mb-3">
                                    <i class="{{ $type['icon'] }} fa-3x text-primary"></i>
                                </div>
                                <h4 class="card-title">{{ $type['name'] }}</h4>
                                <p class="card-text text-muted">{{ $type['description'] }}</p>
                                <div class="type-stats">
                                    <span class="badge bg-primary rounded-pill">{{ $type['count'] }} مشروع</span>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent">
                                <a href="{{ route('projects.index', ['type' => $type['type']]) }}"
                                    class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-arrow-left me-1"></i> عرض المشاريع
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- ======== How to Contribute ======== -->
    <section class="contribute-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="fw-bold mb-4">
                        <i class="fas fa-hand-holding-heart text-success me-2"></i>كيف يمكنك المساهمة؟
                    </h2>
                    <p class="lead mb-4">
                        يمكنك المساهمة في إعادة الإعمار بعدة طرق تناسب إمكانياتك ووقتك
                    </p>

                    <div class="contribute-steps">
                        <div class="step-item mb-4">
                            <div class="step-number">1</div>
                            <div class="step-content">
                                <h5 class="fw-bold">التبرع المالي</h5>
                                <p class="text-muted mb-0">ادعم المشاريع بتبرعات مالية آمنة عبر منصات الدفع الإلكتروني</p>
                            </div>
                        </div>
                        <div class="step-item mb-4">
                            <div class="step-number">2</div>
                            <div class="step-content">
                                <h5 class="fw-bold">التبرع العيني</h5>
                                <p class="text-muted mb-0">تبرع بالمواد الإنشائية أو الأثاث أو المستلزمات الأخرى</p>
                            </div>
                        </div>
                        <div class="step-item">
                            <div class="step-number">3</div>
                            <div class="step-content">
                                <h5 class="fw-bold">التطوع</h5>
                                <p class="text-muted mb-0">ساهم بوقتك ومهاراتك في تنفيذ المشاريع على الأرض</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="contribute-image text-center">
                        <img src="{{ asset('img/contribute-illustration.svg') }}" alt="طرق المساهمة" class="img-fluid"
                            onerror="this.src='https://cdn-icons-png.flaticon.com/512/3135/3135755.png'">
                    </div>
                </div>
            </div>

            <div class="text-center mt-5">
                <a href="{{ route('how-to-contribute') }}" class="btn btn-success btn-lg px-5">
                    <i class="fas fa-info-circle me-2"></i> تعرف على المزيد
                </a>
            </div>
        </div>
    </section>

    <!-- ======== Participating Institutions ======== -->
    <section class="institutions-section py-5 bg-light">
        <div class="container">
            <div class="section-header mb-5">
                <h2 class="section-title text-center fw-bold">
                    <i class="fas fa-building text-info me-2"></i>المؤسسات المشاركة
                </h2>
                <p class="section-subtitle text-center text-muted mb-0">
                    نعمل مع مؤسسات موثوقة لضمان تنفيذ المشاريع بأعلى معايير الجودة
                </p>
            </div>

            <div class="row g-4">
                @forelse($institutions as $institution)
                    <div class="col-lg-3 col-md-4 col-sm-6">
                        <div class="institution-card card text-center h-100 border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="institution-logo mb-3">
                                    <img src="{{ $institution->avatar_url }}" alt="{{ $institution->display_name }}"
                                        class="rounded-circle" style="width: 80px; height: 80px; object-fit: cover;">
                                </div>
                                <h6 class="card-title mb-2">{{ $institution->display_name }}</h6>
                                <div class="institution-stats">
                                    <small class="text-muted">
                                        <i class="fas fa-project-diagram me-1"></i>
                                        {{ $institution->active_projects_count }} مشروع نشط
                                    </small>
                                </div>
                            </div>
                            <div class="card-footer bg-transparent py-3">
                                <a href="{{ route('institutions.show', $institution->id) }}"
                                    class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye me-1"></i> عرض الملف
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="alert alert-info text-center">
                            <i class="fas fa-info-circle me-2"></i> لا توجد مؤسسات مشاركة حالياً
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- ======== Testimonials ======== -->
    <section class="testimonials-section py-5">
        <div class="container">
            <div class="section-header mb-5">
                <h2 class="section-title text-center fw-bold">
                    <i class="fas fa-comment-dots text-warning me-2"></i>ماذا يقول المشاركون؟
                </h2>
                <p class="section-subtitle text-center text-muted mb-0">
                    آراء وتجارب حقيقية من متبرعين ومتطوعين ومؤسسات مشاركة
                </p>
            </div>

            <div class="row">
                <div class="col-lg-10 mx-auto">
                    <div class="testimonials-slider">
                        <div id="testimonialsCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-inner">
                                @foreach($testimonials as $index => $testimonial)
                                    <div class="carousel-item {{ $index === 0 ? 'active' : '' }}">
                                        <div class="testimonial-card card border-0 shadow-sm">
                                            <div class="card-body p-5">
                                                <div class="testimonial-content text-center mb-4">
                                                    <i class="fas fa-quote-left fa-2x text-muted mb-3"></i>
                                                    <p class="lead">{{ $testimonial['content'] }}</p>
                                                </div>
                                                <div class="testimonial-author text-center">
                                                    <img src="{{ $testimonial['avatar'] }}" alt="{{ $testimonial['name'] }}"
                                                        class="rounded-circle mb-3"
                                                        style="width: 80px; height: 80px; object-fit: cover;">
                                                    <h6 class="mb-1">{{ $testimonial['name'] }}</h6>
                                                    <p class="text-muted mb-3">{{ $testimonial['role'] }}</p>
                                                    <div class="rating">
                                                        @for($i = 0; $i < $testimonial['rating']; $i++)
                                                            <i class="fas fa-star text-warning"></i>
                                                        @endfor
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#testimonialsCarousel"
                                data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#testimonialsCarousel"
                                data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ======== Call to Action ======== -->
    <section class="cta-section py-5" style="background: linear-gradient(135deg, #4b6cb7 0%, #182848 100%);">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8 text-center text-white">
                    <h2 class="display-5 fw-bold mb-4">كن جزءاً من التغيير</h2>
                    <p class="lead mb-5">
                        ساهم في إعادة بناء مجتمعك وكن شريكاً في صناعة مستقبل أفضل للأجيال القادمة
                    </p>
                    <div class="d-flex flex-wrap justify-content-center gap-3">
                        @auth
                            <a href="{{ route('projects.create') }}" class="btn btn-light btn-lg px-5 py-3">
                                <i class="fas fa-plus-circle me-2"></i> أضف مشروعاً جديداً
                            </a>
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                                <i class="fas fa-donate me-2"></i> تبرع لمشروع
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-light btn-lg px-5 py-3">
                                <i class="fas fa-user-plus me-2"></i> سجل حساب جديد
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg px-5 py-3">
                                <i class="fas fa-sign-in-alt me-2"></i> سجل دخول
                            </a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection

@push('styles')
    <style>
        .hero-section {
            padding: 100px 0;
        }

        .stat-card {
            transition: transform 0.3s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
        }

        .project-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        }

        .type-card {
            transition: transform 0.3s ease;
        }

        .type-card:hover {
            transform: translateY(-5px);
        }

        .step-item {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
        }

        .institution-card {
            transition: transform 0.3s ease;
        }

        .institution-card:hover {
            transform: translateY(-5px);
        }

        .testimonial-card {
            border-radius: 15px;
            overflow: hidden;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 50px;
            height: 50px;
            background-color: rgba(0, 0, 0, 0.2);
            border-radius: 50%;
            top: 50%;
            transform: translateY(-50%);
        }

        @media (max-width: 768px) {
            .hero-section {
                padding: 60px 0;
                text-align: center;
            }

            .stat-card {
                margin-bottom: 20px;
            }

            .step-item {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // عدادات متحركة للإحصائيات
            const counters = document.querySelectorAll('.stat-number');

            counters.forEach(counter => {
                const updateCount = () => {
                    const target = +counter.getAttribute('data-target') ||
                        +counter.innerText.replace(/[^0-9]/g, '');
                    const count = +counter.innerText.replace(/[^0-9]/g, '');
                    const increment = target / 200;

                    if (count < target) {
                        counter.innerText = Math.ceil(count + increment).toLocaleString();
                        setTimeout(updateCount, 1);
                    } else {
                        counter.innerText = target.toLocaleString();
                    }
                };

                // بدء العد بعد تأخير بسيط
                setTimeout(updateCount, 500);
            });
        });
    </script>
@endpush