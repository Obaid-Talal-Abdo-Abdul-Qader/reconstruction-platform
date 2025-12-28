@extends('layouts.app')

@section('title', 'إنشاء حساب جديد - منصة إعادة الإعمار')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg border-0">
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0">
                        <i class="fas fa-user-plus me-2"></i>إنشاء حساب جديد
                    </h3>
                    <p class="mb-0 mt-2">انضم إلينا للمساهمة في إعادة إعمار مجتمعك</p>
                </div>

                <div class="card-body p-4">
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <strong>حدث خطأ!</strong> يرجى تصحيح الأخطاء التالية:
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="fas fa-check-circle me-2"></i>
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <div class="row">
                            <!-- الاسم الكامل -->
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-user text-primary me-1"></i>الاسم الكامل
                                </label>
                                <input type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       required
                                       autocomplete="name"
                                       autofocus
                                       placeholder="أدخل اسمك الكامل">
                                @error('name')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- البريد الإلكتروني -->
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope text-primary me-1"></i>البريد الإلكتروني
                                </label>
                                <input type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       id="email"
                                       name="email"
                                       value="{{ old('email') }}"
                                       required
                                       autocomplete="email"
                                       placeholder="example@email.com">
                                @error('email')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            <!-- رقم الهاتف -->
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone text-primary me-1"></i>رقم الهاتف
                                </label>
                                <input type="tel"
                                       class="form-control @error('phone') is-invalid @enderror"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone') }}"
                                       required
                                       placeholder="05XXXXXXXX">
                                @error('phone')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- نوع الحساب -->
                            <div class="col-md-6 mb-3">
                                <label for="user_type" class="form-label">
                                    <i class="fas fa-user-tag text-primary me-1"></i>نوع الحساب
                                </label>
                                <select class="form-control @error('user_type') is-invalid @enderror"
                                        id="user_type"
                                        name="user_type"
                                        required>
                                    <option value="">اختر نوع الحساب</option>
                                    <option value="citizen" {{ old('user_type') == 'citizen' ? 'selected' : '' }}>
                                        👨‍👩‍👧‍👦 مواطن
                                    </option>
                                    <option value="volunteer" {{ old('user_type') == 'volunteer' ? 'selected' : '' }}>
                                        🤝 متطوع
                                    </option>
                                    <option value="institution" {{ old('user_type') == 'institution' ? 'selected' : '' }}>
                                        🏢 مؤسسة
                                    </option>
                                </select>
                                @error('user_type')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- حقل اسم المؤسسة (يظهر فقط عند اختيار مؤسسة) -->
                        <div id="institution_field" class="mb-3" style="display: none;">
                            <label for="institution_name" class="form-label">
                                <i class="fas fa-building text-primary me-1"></i>اسم المؤسسة
                            </label>
                            <input type="text"
                                   class="form-control @error('institution_name') is-invalid @enderror"
                                   id="institution_name"
                                   name="institution_name"
                                   value="{{ old('institution_name') }}"
                                   placeholder="أدخل اسم المؤسسة الرسمي">
                            <small class="text-muted">يظهر هذا الحقل فقط عند اختيار نوع الحساب "مؤسسة"</small>
                            @error('institution_name')
                                <div class="invalid-feedback">
                                    <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                </div>
                            @enderror
                        </div>

                        <div class="row">
                            <!-- كلمة المرور -->
                            <div class="col-md-6 mb-3">
                                <label for="password" class="form-label">
                                    <i class="fas fa-lock text-primary me-1"></i>كلمة المرور
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control @error('password') is-invalid @enderror"
                                           id="password"
                                           name="password"
                                           required
                                           autocomplete="new-password"
                                           placeholder="8 أحرف على الأقل">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePassword">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                                <div class="form-text">
                                    <small>يجب أن تحتوي على 8 أحرف على الأقل</small>
                                </div>
                                @error('password')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>

                            <!-- تأكيد كلمة المرور -->
                            <div class="col-md-6 mb-3">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-lock text-primary me-1"></i>تأكيد كلمة المرور
                                </label>
                                <div class="input-group">
                                    <input type="password"
                                           class="form-control"
                                           id="password_confirmation"
                                           name="password_confirmation"
                                           required
                                           autocomplete="new-password"
                                           placeholder="أعد إدخال كلمة المرور">
                                    <button class="btn btn-outline-secondary" type="button" id="togglePasswordConfirm">
                                        <i class="fas fa-eye"></i>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- شروط الخدمة -->
                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input @error('terms') is-invalid @enderror"
                                       type="checkbox"
                                       id="terms"
                                       name="terms"
                                       required>
                                <label class="form-check-label" for="terms">
                                    أوافق على <a href="#" target="_blank">شروط الاستخدام</a>
                                    و <a href="#" target="_blank">سياسة الخصوصية</a>
                                </label>
                                @error('terms')
                                    <div class="invalid-feedback">
                                        <i class="fas fa-exclamation-circle"></i> {{ $message }}
                                    </div>
                                @enderror
                            </div>
                        </div>

                        <!-- زر التسجيل -->
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-lg py-3" id="submitBtn">
                                <i class="fas fa-user-plus me-2"></i>
                                <span id="submitText">إنشاء الحساب</span>
                                <span id="loadingSpinner" style="display: none;">
                                    <i class="fas fa-spinner fa-spin"></i> جاري الإنشاء...
                                </span>
                            </button>
                        </div>

                        <!-- روابط مساعدة -->
                        <div class="text-center mt-4">
                            <p class="mb-2">
                                <a href="{{ route('login') }}" class="text-decoration-none">
                                    <i class="fas fa-sign-in-alt me-1"></i>لديك حساب بالفعل؟ تسجيل الدخول
                                </a>
                            </p>
                            <p class="mb-0">
                                <a href="{{ route('password.request') }}" class="text-decoration-none">
                                    <i class="fas fa-key me-1"></i>نسيت كلمة المرور؟
                                </a>
                            </p>
                        </div>
                    </form>
                </div>

                <div class="card-footer text-center py-3 bg-light">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        بتسجيلك في المنصة، توافق على المساهمة في إعادة الإعمار بشكل إيجابي ومسؤول
                    </small>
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
}

.card-header {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
}

.input-group-text {
    background-color: #f8f9fa;
    border: 1px solid #ced4da;
}

.btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    transition: all 0.3s ease;
}

.btn-primary:hover {
    background: linear-gradient(135deg, #5a6fd8 0%, #6a4090 100%);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
}

.form-label {
    font-weight: 600;
    color: #495057;
}

.form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.25rem rgba(102, 126, 234, 0.25);
}

.invalid-feedback {
    display: block;
}

#institution_field {
    transition: all 0.3s ease;
    padding: 15px;
    background-color: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

/* تحسينات للهواتف */
@media (max-width: 768px) {
    .card-body {
        padding: 20px;
    }

    .btn-lg {
        padding: 12px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // التحكم في ظهور حقل المؤسسة
    const userTypeSelect = document.getElementById('user_type');
    const institutionField = document.getElementById('institution_field');
    const institutionInput = document.getElementById('institution_name');

    userTypeSelect.addEventListener('change', function() {
        if (this.value === 'institution') {
            institutionField.style.display = 'block';
            institutionInput.required = true;
        } else {
            institutionField.style.display = 'none';
            institutionInput.required = false;
            institutionInput.value = '';
        }
    });

    // تشغيل الحدث عند التحميل إذا كانت القيمة مختارة مسبقاً
    if (userTypeSelect.value === 'institution') {
        userTypeSelect.dispatchEvent(new Event('change'));
    }

    // إظهار/إخفاء كلمة المرور
    const togglePassword = document.getElementById('togglePassword');
    const togglePasswordConfirm = document.getElementById('togglePasswordConfirm');
    const passwordField = document.getElementById('password');
    const passwordConfirmField = document.getElementById('password_confirmation');

    togglePassword.addEventListener('click', function() {
        const type = passwordField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordField.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });

    togglePasswordConfirm.addEventListener('click', function() {
        const type = passwordConfirmField.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordConfirmField.setAttribute('type', type);
        this.innerHTML = type === 'password' ? '<i class="fas fa-eye"></i>' : '<i class="fas fa-eye-slash"></i>';
    });

    // إظهار رسالة التحميل عند التسجيل
    const registerForm = document.getElementById('registerForm');
    const submitBtn = document.getElementById('submitBtn');
    const submitText = document.getElementById('submitText');
    const loadingSpinner = document.getElementById('loadingSpinner');

    registerForm.addEventListener('submit', function() {
        submitBtn.disabled = true;
        submitText.style.display = 'none';
        loadingSpinner.style.display = 'inline';
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> جاري إنشاء الحساب...';
    });

    // التحقق من مطابقة كلمة المرور
    passwordConfirmField.addEventListener('input', function() {
        if (passwordField.value !== this.value) {
            this.classList.add('is-invalid');
            this.classList.remove('is-valid');
        } else {
            this.classList.remove('is-invalid');
            this.classList.add('is-valid');
        }
    });

    passwordField.addEventListener('input', function() {
        if (passwordConfirmField.value && passwordConfirmField.value !== this.value) {
            passwordConfirmField.classList.add('is-invalid');
            passwordConfirmField.classList.remove('is-valid');
        }
    });
});
</script>
@endpush
