@extends('layouts.app')

@section('title', 'كيفية المساهمة في إعادة الإعمار')
@section('page-title', 'كيفية المساهمة')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-md-12">
                <!-- مقدمة -->
                <div class="card mb-4">
                    <div class="card-body text-center py-5">
                        <h1 class="display-4 mb-3">🤝 كيف يمكنك المساهمة؟</h1>
                        <p class="lead mb-4">
                            كل مساهمة، مهما كانت صغيرة، تساعد في إعادة بناء مجتمعنا
                        </p>
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <div class="h-100 p-4 bg-light rounded">
                                    <i class="fas fa-donate fa-3x text-primary mb-3"></i>
                                    <h4>التبرع المالي</h4>
                                    <p>ساهم مادياً في دعم المشاريع</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="h-100 p-4 bg-light rounded">
                                    <i class="fas fa-hands-helping fa-3x text-success mb-3"></i>
                                    <h4>التطوع</h4>
                                    <p>ساهم بوقتك وجهدك</p>
                                </div>
                            </div>
                            <div class="col-md-4 mb-3">
                                <div class="h-100 p-4 bg-light rounded">
                                    <i class="fas fa-comments fa-3x text-info mb-3"></i>
                                    <h4>المشاركة</h4>
                                    <p>شارك بأفكارك وتعليقاتك</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- خطوات المساهمة -->
                <div class="card mb-4">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-footsteps me-2"></i>خطوات المساهمة
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($steps as $index => $step)
                                <div class="col-md-6 mb-4">
                                    <div class="card h-100 border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0">
                                                    <span class="badge bg-primary rounded-circle p-3 me-3">
                                                        {{ $index + 1 }}
                                                    </span>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h5 class="card-title">{{ $step['title'] }}</h5>
                                                    <p class="card-text">{{ $step['description'] }}</p>
                                                    <ul class="list-unstyled">
                                                        @foreach($step['features'] as $feature)
                                                            <li class="mb-1">
                                                                <i class="fas fa-check text-success me-2"></i>
                                                                {{ $feature }}
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- أنواع المساهمات -->
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-hand-holding-heart me-2"></i>أنواع المساهمات
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            @foreach($contributionTypes as $type)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 text-center border-0 shadow-sm">
                                        <div class="card-body">
                                            <div class="mb-3">
                                                <i class="{{ $type['icon'] }} fa-3x" style="color: {{ $type['color'] }}"></i>
                                            </div>
                                            <h5 class="card-title">{{ $type['title'] }}</h5>
                                            <p class="card-text">{{ $type['description'] }}</p>
                                            <ul class="list-unstyled text-start">
                                                @foreach($type['features'] as $feature)
                                                    <li class="mb-1">
                                                        <i class="fas fa-circle text-success me-2" style="font-size: 8px"></i>
                                                        {{ $feature }}
                                                    </li>
                                                @endforeach
                                            </ul>
                                            @if($type['button_text'])
                                                <a href="{{ $type['button_link'] }}" class="btn mt-3"
                                                    style="background-color: {{ $type['color'] }}; color: white">
                                                    {{ $type['button_text'] }}
                                                </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- نصائح وإرشادات -->
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-lightbulb me-2"></i>نصائح وإرشادات
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <div class="card border-info">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-shield-alt text-info me-2"></i>نصائح الأمان
                                        </h5>
                                        <ul>
                                            <li class="mb-2">تأكد من صحة المشروع والمؤسسة المنفذة</li>
                                            <li class="mb-2">استخدم طرق الدفع الآمنة</li>
                                            <li class="mb-2">احتفظ بإيصالات التبرع</li>
                                            <li class="mb-2">لا تشارك معلوماتك البنكية مع أي جهة غير موثوقة</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <div class="card border-warning">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-star text-warning me-2"></i>أفضل الممارسات
                                        </h5>
                                        <ul>
                                            <li class="mb-2">تابع تقدم المشاريع التي تبرعت لها</li>
                                            <li class="mb-2">شارك تجربتك مع الآخرين</li>
                                            <li class="mb-2">تطوع في مجال خبرتك</li>
                                            <li class="mb-2">قدم اقتراحات بناءة للمشاريع</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دعوة للعمل -->
                <div class="text-center mt-5">
                    <h3 class="mb-4">🚀 مستعد للمساهمة؟</h3>
                    <p class="lead mb-4">اختر طريقة المساهمة المناسبة لك وابدأ الآن</p>
                    <div class="d-flex justify-content-center flex-wrap gap-3">
                        <a href="{{ route('projects.index') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-project-diagram me-2"></i> استكشاف المشاريع
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-success btn-lg">
                            <i class="fas fa-user-plus me-2"></i> إنشاء حساب
                        </a>
                        <a href="{{ route('contact') }}" class="btn btn-info btn-lg">
                            <i class="fas fa-question-circle me-2"></i> الاستفسار
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .card {
            border-radius: 15px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-5px);
        }

        .badge.bg-primary {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        ul li {
            padding: 5px 0;
        }

        .btn-lg {
            padding: 12px 30px;
            font-size: 1.1rem;
        }

        @media (max-width: 768px) {
            .display-4 {
                font-size: 2.5rem;
            }

            .btn-lg {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
@endpush