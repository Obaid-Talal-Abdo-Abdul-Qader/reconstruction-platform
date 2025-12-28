@extends('layouts.app')

@section('title', 'تعديل المشروع: ' . $project->title)

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-warning text-white py-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">
                            <i class="fas fa-edit me-2"></i>تعديل المشروع: {{ $project->title }}
                        </h3>
                        <div>
                            <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-light btn-sm me-2">
                                <i class="fas fa-eye me-1"></i> عرض
                            </a>
                            <a href="{{ route('projects.index') }}" class="btn btn-light btn-sm">
                                <i class="fas fa-arrow-right me-1"></i> عودة
                            </a>
                        </div>
                    </div>
                </div>

                <div class="card-body p-4">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <strong>حدثت الأخطاء التالية:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('projects.update', $project) }}" enctype="multipart/form-data" id="projectForm">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- معلومات أساسية -->
                            <div class="col-md-6 mb-4">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-info-circle text-primary me-2"></i>المعلومات الأساسية
                                </h5>

                                <!-- عنوان المشروع -->
                                <div class="mb-3">
                                    <label for="title" class="form-label fw-bold">
                                        <i class="fas fa-heading text-primary me-1"></i>عنوان المشروع
                                    </label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                           id="title" name="title" value="{{ old('title', $project->title) }}" required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- نوع المشروع -->
                                <div class="mb-3">
                                    <label for="project_type" class="form-label fw-bold">
                                        <i class="fas fa-tag text-primary me-1"></i>نوع المشروع
                                    </label>
                                    <select class="form-control @error('project_type') is-invalid @enderror"
                                            id="project_type" name="project_type" required>
                                        <option value="school" {{ old('project_type', $project->project_type) == 'school' ? 'selected' : '' }}>
                                            🏫 مدرسة
                                        </option>
                                        <option value="hospital" {{ old('project_type', $project->project_type) == 'hospital' ? 'selected' : '' }}>
                                            🏥 مستشفى
                                        </option>
                                        <option value="house" {{ old('project_type', $project->project_type) == 'house' ? 'selected' : '' }}>
                                            🏠 بيت/مسكن
                                        </option>
                                        <option value="road" {{ old('project_type', $project->project_type) == 'road' ? 'selected' : '' }}>
                                            🛣️ طريق
                                        </option>
                                        <option value="mosque" {{ old('project_type', $project->project_type) == 'mosque' ? 'selected' : '' }}>
                                            🕌 مسجد
                                        </option>
                                        <option value="water" {{ old('project_type', $project->project_type) == 'water' ? 'selected' : '' }}>
                                            💧 مشروع مياه
                                        </option>
                                        <option value="other" {{ old('project_type', $project->project_type) == 'other' ? 'selected' : '' }}>
                                            📦 أخرى
                                        </option>
                                    </select>
                                    @error('project_type')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- وصف المشروع -->
                                <div class="mb-3">
                                    <label for="description" class="form-label fw-bold">
                                        <i class="fas fa-align-left text-primary me-1"></i>وصف المشروع
                                    </label>
                                    <textarea class="form-control @error('description') is-invalid @enderror"
                                              id="description" name="description" rows="5" required>{{ old('description', $project->description) }}</textarea>
                                    @error('description')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- حالة المشروع -->
                                <div class="mb-3">
                                    <label for="status" class="form-label fw-bold">
                                        <i class="fas fa-hourglass-half text-primary me-1"></i>حالة المشروع
                                    </label>
                                    <select class="form-control @error('status') is-invalid @enderror"
                                            id="status" name="status" required>
                                        <option value="planning" {{ old('status', $project->status) == 'planning' ? 'selected' : '' }}>
                                            📋 قيد التخطيط
                                        </option>
                                        <option value="active" {{ old('status', $project->status) == 'active' ? 'selected' : '' }}>
                                            🚀 نشط
                                        </option>
                                        <option value="paused" {{ old('status', $project->status) == 'paused' ? 'selected' : '' }}>
                                            ⏸️ متوقف
                                        </option>
                                        <option value="completed" {{ old('status', $project->status) == 'completed' ? 'selected' : '' }}>
                                            ✅ مكتمل
                                        </option>
                                        <option value="cancelled" {{ old('status', $project->status) == 'cancelled' ? 'selected' : '' }}>
                                            ❌ ملغي
                                        </option>
                                    </select>
                                    @error('status')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <!-- الموقع والتواريخ -->
                            <div class="col-md-6 mb-4">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-map-marker-alt text-success me-2"></i>الموقع والجدول الزمني
                                </h5>

                                <!-- المدينة -->
                                <div class="mb-3">
                                    <label for="city" class="form-label fw-bold">
                                        <i class="fas fa-city text-success me-1"></i>المدينة
                                    </label>
                                    <input type="text" class="form-control @error('city') is-invalid @enderror"
                                           id="city" name="city" value="{{ old('city', $project->city) }}" required>
                                    @error('city')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- العنوان التفصيلي -->
                                <div class="mb-3">
                                    <label for="address" class="form-label fw-bold">
                                        <i class="fas fa-location-dot text-success me-1"></i>العنوان التفصيلي
                                    </label>
                                    <textarea class="form-control @error('address') is-invalid @enderror"
                                              id="address" name="address" rows="3" required>{{ old('address', $project->address) }}</textarea>
                                    @error('address')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- تاريخ البدء -->
                                <div class="mb-3">
                                    <label for="start_date" class="form-label fw-bold">
                                        <i class="fas fa-calendar-plus text-success me-1"></i>تاريخ البدء
                                    </label>
                                    <input type="date" class="form-control @error('start_date') is-invalid @enderror"
                                           id="start_date" name="start_date" value="{{ old('start_date', $project->start_date->format('Y-m-d')) }}" required>
                                    @error('start_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- تاريخ الانتهاء المتوقع -->
                                <div class="mb-3">
                                    <label for="expected_end_date" class="form-label fw-bold">
                                        <i class="fas fa-calendar-check text-success me-1"></i>تاريخ الانتهاء المتوقع
                                    </label>
                                    <input type="date" class="form-control @error('expected_end_date') is-invalid @enderror"
                                           id="expected_end_date" name="expected_end_date"
                                           value="{{ old('expected_end_date', $project->expected_end_date ? $project->expected_end_date->format('Y-m-d') : '') }}">
                                    @error('expected_end_date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- نسبة الإنجاز -->
                                <div class="mb-3">
                                    <label for="completion_percentage" class="form-label fw-bold">
                                        <i class="fas fa-chart-line text-success me-1"></i>نسبة الإنجاز (%)
                                    </label>
                                    <input type="range" class="form-range @error('completion_percentage') is-invalid @enderror"
                                           id="completion_percentage" name="completion_percentage"
                                           min="0" max="100" value="{{ old('completion_percentage', $project->completion_percentage) }}"
                                           oninput="document.getElementById('percentageValue').textContent = this.value + '%'">
                                    <div class="d-flex justify-content-between">
                                        <small>0%</small>
                                        <span id="percentageValue" class="badge bg-primary">{{ old('completion_percentage', $project->completion_percentage) }}%</span>
                                        <small>100%</small>
                                    </div>
                                    @error('completion_percentage')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <!-- الميزانية -->
                                <div class="mb-3">
                                    <label for="budget" class="form-label fw-bold">
                                        <i class="fas fa-money-bill-wave text-success me-1"></i>الميزانية (ريال سعودي)
                                    </label>
                                    <input type="number" class="form-control @error('budget') is-invalid @enderror"
                                           id="budget" name="budget" value="{{ old('budget', $project->budget) }}"
                                           min="0" step="1000">
                                    @error('budget')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- اختيار المؤسسة (للمشرفين فقط) -->
                        @if(auth()->user()->isAdmin())
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-building text-warning me-2"></i>تحديد المؤسسة المنفذة
                                </h5>
                                <div class="mb-3">
                                    <label for="institution_id" class="form-label fw-bold">
                                        <i class="fas fa-handshake text-warning me-1"></i>المؤسسة المنفذة
                                    </label>
                                    <select class="form-control @error('institution_id') is-invalid @enderror"
                                            id="institution_id" name="institution_id">
                                        <option value="">اختر المؤسسة المنفذة</option>
                                        @foreach($institutions as $institution)
                                            <option value="{{ $institution->id }}"
                                                {{ old('institution_id', $project->institution_id) == $institution->id ? 'selected' : '' }}>
                                                {{ $institution->institution_name ?? $institution->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('institution_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- الصور الحالية -->
                        @if($project->images->count() > 0)
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-images text-info me-2"></i>الصور الحالية
                                </h5>
                                <div class="row">
                                    @foreach($project->images as $image)
                                    <div class="col-md-2 col-sm-3 col-4 mb-3">
                                        <div class="position-relative">
                                            <img src="{{ Storage::url($image->image_path) }}"
                                                 alt="صورة المشروع"
                                                 class="img-thumbnail"
                                                 style="width: 150px; height: 150px; object-fit: cover;">
                                            @if($image->is_main)
                                            <span class="position-absolute top-0 start-0 badge bg-success m-1">
                                                رئيسية
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        @endif

                        <!-- رفع صور جديدة -->
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <h5 class="border-bottom pb-2 mb-3">
                                    <i class="fas fa-cloud-upload-alt text-info me-2"></i>إضافة صور جديدة
                                </h5>
                                <div class="mb-3">
                                    <label for="images" class="form-label fw-bold">
                                        <i class="fas fa-image text-info me-1"></i>رفع صور جديدة
                                    </label>
                                    <input type="file" class="form-control @error('images.*') is-invalid @enderror"
                                           id="images" name="images[]" multiple accept="image/*">
                                    <small class="text-muted">يمكن رفع أكثر من صورة (الحجم الأقصى 2MB للصورة)</small>
                                    @error('images.*')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror

                                    <!-- معاينة الصور الجديدة -->
                                    <div class="row mt-3" id="imagePreview"></div>
                                </div>
                            </div>
                        </div>

                        <!-- أزرار الإجراءات -->
                        <div class="row">
                            <div class="col-md-12">
                                <div class="d-flex justify-content-between">
                                    <div>
                                        <a href="{{ route('projects.show', $project->slug) }}" class="btn btn-outline-secondary me-2">
                                            <i class="fas fa-times me-1"></i> إلغاء
                                        </a>
                                        @if(auth()->user()->isAdmin())
                                        <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal">
                                            <i class="fas fa-trash me-1"></i> حذف المشروع
                                        </button>
                                        @endif
                                    </div>
                                    <button type="submit" class="btn btn-warning px-5" id="submitBtn">
                                        <i class="fas fa-save me-1"></i>
                                        <span id="submitText">حفظ التعديلات</span>
                                        <span id="loadingSpinner" style="display: none;">
                                            <i class="fas fa-spinner fa-spin"></i> جاري الحفظ...
                                        </span>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal حذف المشروع -->
@if(auth()->user()->isAdmin())
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i>تأكيد الحذف
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="lead">هل أنت متأكد من حذف المشروع "<strong>{{ $project->title }}</strong>"؟</p>
                <p class="text-danger">
                    <i class="fas fa-exclamation-circle me-1"></i>
                    هذا الإجراء لا يمكن التراجع عنه. سيتم حذف المشروع وجميع البيانات المرتبطة به.
                </p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> نعم، احذف المشروع
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
// نفس السكريبت الموجود في صفحة create
document.addEventListener('DOMContentLoaded', function() {
    // معاينة الصور الجديدة
    const imagesInput = document.getElementById('images');
    const imagePreview = document.getElementById('imagePreview');

    imagesInput.addEventListener('change', function() {
        imagePreview.innerHTML = '';

        for (let i = 0; i < this.files.length; i++) {
            const file = this.files[i];
            const reader = new FileReader();

            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'col-md-2 col-sm-3 col-4 mb-3';
                img.style.width = '150px';
                img.style.height = '150px';
                img.style.objectFit = 'cover';
                img.style.borderRadius = '8px';
                img.style.border = '2px solid #dee2e6';
                imagePreview.appendChild(img);
            }

            reader.readAsDataURL(file);
        }
    });

    // إظهار رسالة التحميل عند الإرسال
    const projectForm = document.getElementById('projectForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const loadingSpinner = document.getElementById('loadingSpinner');

    projectForm.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitText.style.display = 'none';
        loadingSpinner.style.display = 'inline';
    });
});
</script>
@endpush
