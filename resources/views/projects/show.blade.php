@extends('layouts.app')

@section('title', $project->title)
@section('page-title', $project->title)

@section('content')
    <div class="row">
        <div class="col-md-8">
            <!-- الصور الرئيسية -->
            <div class="card">
                <div class="card-body">
                    <div id="projectCarousel" class="carousel slide" data-ride="carousel">
                        <div class="carousel-inner">
                            @foreach($project->images as $key => $image)
                                <div class="carousel-item {{ $key == 0 ? 'active' : '' }}">
                                    <img src="{{ asset($image->image_path) }}" class="d-block w-100" alt="{{ $project->title }}"
                                        style="height: 400px; object-fit: cover;">
                                    @if($image->caption)
                                        <div class="carousel-caption d-none d-md-block">
                                            <p>{{ $image->caption }}</p>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>

                        @if($project->images->count() > 1)
                            <a class="carousel-control-prev" href="#projectCarousel" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">السابق</span>
                            </a>
                            <a class="carousel-control-next" href="#projectCarousel" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">التالي</span>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <!-- معلومات المشروع -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">عن المشروع</h3>
                </div>
                <div class="card-body">
                    <p>{{ $project->description }}</p>

                    <div class="row mt-4">
                        <div class="col-md-6">
                            <h5>معلومات المشروع</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>نوع المشروع:</strong></td>
                                    <td>{{ $project->type_label }}</td>
                                </tr>
                                <tr>
                                    <td><strong>الموقع:</strong></td>
                                    <td>{{ $project->location }}</td>
                                </tr>
                                <tr>
                                    <td><strong>تاريخ البدء:</strong></td>
                                    <td>{{ $project->start_date->format('Y-m-d') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>تاريخ الانتهاء المتوقع:</strong></td>
                                    <td>{{ $project->expected_end_date->format('Y-m-d') }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="col-md-6">
                            <h5>معلومات التمويل</h5>
                            <table class="table table-sm">
                                <tr>
                                    <td><strong>الممول:</strong></td>
                                    <td>{{ $project->funder ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>الجهة المنفذة:</strong></td>
                                    <td>{{ $project->executing_agency ?? 'غير محدد' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>الميزانية:</strong></td>
                                    <td>{{ $project->budget ? number_format($project->budget, 2) . ' ريال' : 'غير محدد' }}
                                    </td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- **هنا تضع قسم الخريطة** -->
            @if($project->latitude && $project->longitude)
                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">موقع المشروع</h3>
                    </div>
                    <div class="card-body">
                        <x-google-map :latitude="$project->latitude" :longitude="$project->longitude"
                            :marker-title="$project->title" height="300px" />
                    </div>
                </div>
            @endif

            <!-- التعليقات -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">التعليقات</h3>
                </div>
                <div class="card-body">
                    @auth
                        <form action="{{ route('projects.comment', $project) }}" method="POST">
                            @csrf
                            <div class="form-group">
                                <textarea name="content" class="form-control" rows="3"
                                    placeholder="اكتب تعليقك هنا..."></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">إرسال التعليق</button>
                        </form>
                    @else
                        <p class="text-center">
                            <a href="{{ route('login') }}">سجل الدخول</a> لإضافة تعليق
                        </p>
                    @endauth

                    <hr>

                    <div class="comments-section">
                        @foreach($project->comments as $comment)
                            <div class="media mb-3">
                                <img src="{{ $comment->user->avatar_url }}" class="mr-3 rounded-circle" width="50"
                                    alt="{{ $comment->user->name }}">
                                <div class="media-body">
                                    <h6 class="mt-0">{{ $comment->user->name }}</h6>
                                    <p>{{ $comment->content }}</p>
                                    <small class="text-muted">{{ $comment->time_ago }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- شريط التقدم -->
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">مستوى الإنجاز</h3>
                </div>
                <div class="card-body text-center">
                    <div class="progress mb-3" style="height: 30px;">
                        <div class="progress-bar bg-success" role="progressbar" style="width: {{ $project->progress }}%">
                            {{ $project->progress }}%
                        </div>
                    </div>
                    <p class="text-muted">
                        {{ $project->progress }}% من العمل تم إنجازه
                    </p>
                </div>
            </div>

            <!-- المؤسسة المنفذة -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">المؤسسة المنفذة</h3>
                </div>
                <div class="card-body text-center">
                    <img src="{{ $project->institution->avatar_url }}" class="rounded-circle mb-3" width="80"
                        alt="{{ $project->institution->name }}">
                    <h5>{{ $project->institution->name }}</h5>
                    <p class="text-muted">{{ $project->institution->bio ?? 'لا يوجد وصف' }}</p>

                    <div class="rating mb-3">
                        @php $rating = $project->institution->average_rating; @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <i class="fas fa-star {{ $i <= $rating ? 'text-warning' : 'text-muted' }}"></i>
                        @endfor
                        <span class="text-muted">({{ number_format($rating, 1) }})</span>
                    </div>

                    <a href="{{ route('institutions.show', $project->institution) }}"
                        class="btn btn-outline-primary btn-sm">
                        زيارة صفحة المؤسسة
                    </a>
                </div>
            </div>

            <!-- التبرعات -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">المساهمات</h3>
                </div>
                <div class="card-body">
                    <div class="text-center mb-3">
                        <h4>{{ number_format($project->total_donations, 2) }} ريال</h4>
                        <p class="text-muted">إجمالي التبرعات</p>
                    </div>

                    @auth
                        <button type="button" class="btn btn-primary btn-block mb-2" data-toggle="modal"
                            data-target="#donateModal">
                            <i class="fas fa-donate"></i> تبرع الآن
                        </button>

                        <button type="button" class="btn btn-success btn-block" data-toggle="modal"
                            data-target="#volunteerModal">
                            <i class="fas fa-hands-helping"></i> تطوع للمشروع
                        </button>
                    @else
                        <p class="text-center">
                            <a href="{{ route('login') }}" class="btn btn-primary btn-block mb-2">
                                <i class="fas fa-donate"></i> تبرع الآن
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-success btn-block">
                                <i class="fas fa-hands-helping"></i> تطوع للمشروع
                            </a>
                        </p>
                    @endauth
                </div>
            </div>

            <!-- معلومات سريعة -->
            <div class="card mt-3">
                <div class="card-header">
                    <h3 class="card-title">معلومات سريعة</h3>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled">
                        <li class="mb-2">
                            <i class="fas fa-eye text-info"></i>
                            <strong>المشاهدات:</strong> {{ $project->views }}
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-comments text-info"></i>
                            <strong>التعليقات:</strong> {{ $project->comments->count() }}
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-donate text-info"></i>
                            <strong>المتبرعين:</strong> {{ $project->donations->count() }}
                        </li>
                        <li class="mb-2">
                            <i class="fas fa-users text-info"></i>
                            <strong>المتطوعين:</strong>
                            {{ $project->volunteerRequests->where('status', 'approved')->count() }}
                        </li>
                        <li>
                            <i class="fas fa-star text-info"></i>
                            <strong>التقييم:</strong> {{ number_format($project->average_rating, 1) }} من 5
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <!-- نافذة التبرع -->
    @auth
        <div class="modal fade" id="donateModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">التبرع للمشروع</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('donate.store', $project) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <!-- محتوى نافذة التبرع -->
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">تأكيد التبرع</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- نافذة التطوع -->
        <div class="modal fade" id="volunteerModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">التطوع للمشروع</h5>
                        <button type="button" class="close" data-dismiss="modal">
                            <span>&times;</span>
                        </button>
                    </div>
                    <form action="{{ route('volunteer.apply', $project) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <!-- محتوى نافذة التطوع -->
                        </div>
                        <div class="modal-footer">
                            <button type="submit" class="btn btn-primary">إرسال طلب التطوع</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endauth
@endsection

@push('scripts')
    <script>
        // تفعيل السلايدر
        $(document).ready(function () {
            $('.carousel').carousel();
        });
    </script>
@endpush