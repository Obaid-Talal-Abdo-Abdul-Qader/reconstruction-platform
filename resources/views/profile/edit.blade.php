@extends('layouts.app')

@section('title', 'الملف الشخصي')
@section('page-title', 'الملف الشخصي')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">لوحة التحكم</a></li>
    <li class="breadcrumb-item active">الملف الشخصي</li>
@endsection

@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-primary">
                <div class="card-body box-profile">
                    <div class="text-center">
                        <img class="profile-user-img img-fluid img-circle" src="{{ auth()->user()->avatar_url }}"
                            alt="صورة المستخدم">
                    </div>

                    <h3 class="profile-username text-center">{{ auth()->user()->name }}</h3>

                    <p class="text-muted text-center">
                        {{ match (auth()->user()->user_type) {
        'admin' => 'المشرف العام',
        'institution' => 'مؤسسة',
        'volunteer' => 'متطوع',
        default => 'مواطن'
    } }}
                    </p>

                    <ul class="list-group list-group-unbordered mb-3">
                        <li class="list-group-item">
                            <b>البريد الإلكتروني</b>
                            <a class="float-left">{{ auth()->user()->email }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>رقم الهاتف</b>
                            <a class="float-left">{{ auth()->user()->phone ?? 'غير مضبوط' }}</a>
                        </li>
                        <li class="list-group-item">
                            <b>تاريخ التسجيل</b>
                            <a class="float-left">{{ auth()->user()->created_at->format('Y-m-d') }}</a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header p-2">
                    <ul class="nav nav-pills">
                        <li class="nav-item">
                            <a class="nav-link active" href="#settings" data-toggle="tab">الإعدادات</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#security" data-toggle="tab">الأمان</a>
                        </li>
                        @if(auth()->user()->isInstitution())
                            <li class="nav-item">
                                <a class="nav-link" href="#social" data-toggle="tab">وسائل التواصل</a>
                            </li>
                        @endif
                    </ul>
                </div>

                <div class="card-body">
                    <div class="tab-content">
                        <!-- الإعدادات -->
                        <div class="tab-pane active" id="settings">
                            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="name">الاسم الكامل</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                                        name="name" value="{{ old('name', auth()->user()->name) }}">
                                    @error('name')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="email">البريد الإلكتروني</label>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                                        name="email" value="{{ old('email', auth()->user()->email) }}">
                                    @error('email')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="phone">رقم الهاتف</label>
                                    <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                                        name="phone" value="{{ old('phone', auth()->user()->phone) }}">
                                    @error('phone')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="address">العنوان</label>
                                    <textarea class="form-control @error('address') is-invalid @enderror" id="address"
                                        name="address" rows="2">{{ old('address', auth()->user()->address) }}</textarea>
                                    @error('address')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="bio">نبذة عني</label>
                                    <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio"
                                        rows="4">{{ old('bio', auth()->user()->bio) }}</textarea>
                                    @error('bio')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="avatar">الصورة الشخصية</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input @error('avatar') is-invalid @enderror"
                                            id="avatar" name="avatar" accept="image/*">
                                        <label class="custom-file-label" for="avatar">اختر صورة</label>
                                        @error('avatar')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                    <small class="form-text text-muted">الحجم الأقصى: 2MB، الصيغ المسموحة: jpg, png,
                                        gif</small>
                                </div>

                                <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                            </form>
                        </div>

                        <!-- الأمان -->
                        <div class="tab-pane" id="security">
                            <form action="{{ route('profile.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group">
                                    <label for="current_password">كلمة المرور الحالية</label>
                                    <input type="password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        id="current_password" name="current_password">
                                    @error('current_password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password">كلمة المرور الجديدة</label>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror"
                                        id="password" name="password">
                                    @error('password')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label for="password_confirmation">تأكيد كلمة المرور الجديدة</label>
                                    <input type="password" class="form-control" id="password_confirmation"
                                        name="password_confirmation">
                                </div>

                                <button type="submit" class="btn btn-primary">تغيير كلمة المرور</button>
                            </form>
                        </div>

                        <!-- وسائل التواصل (للمؤسسات فقط) -->
                        @if(auth()->user()->isInstitution())
                            <div class="tab-pane" id="social">
                                <form action="{{ route('profile.update') }}" method="POST">
                                    @csrf
                                    @method('PUT')

                                    <div class="form-group">
                                        <label for="website">الموقع الإلكتروني</label>
                                        <input type="url" class="form-control @error('website') is-invalid @enderror"
                                            id="website" name="website" value="{{ old('website', auth()->user()->website) }}">
                                        @error('website')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="facebook">Facebook</label>
                                        <input type="url" class="form-control @error('facebook') is-invalid @enderror"
                                            id="facebook" name="facebook"
                                            value="{{ old('facebook', auth()->user()->facebook) }}">
                                        @error('facebook')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="twitter">Twitter</label>
                                        <input type="url" class="form-control @error('twitter') is-invalid @enderror"
                                            id="twitter" name="twitter" value="{{ old('twitter', auth()->user()->twitter) }}">
                                        @error('twitter')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="form-group">
                                        <label for="linkedin">LinkedIn</label>
                                        <input type="url" class="form-control @error('linkedin') is-invalid @enderror"
                                            id="linkedin" name="linkedin"
                                            value="{{ old('linkedin', auth()->user()->linkedin) }}">
                                        @error('linkedin')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn btn-primary">حفظ التغييرات</button>
                                </form>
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
        // عرض اسم الملف المختار
        document.querySelector('.custom-file-input').addEventListener('change', function (e) {
            var fileName = document.getElementById("avatar").files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });
    </script>
@endpush