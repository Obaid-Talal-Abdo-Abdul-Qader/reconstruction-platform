@extends('layouts.app')

@section('title', 'لوحة تحكم المواطن')

@section('content')
    <div class="container py-4">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0">
                            <i class="fas fa-home me-2"></i>لوحة تحكم المواطن
                        </h4>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <!-- إحصائيات سريعة -->
                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-info">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-project-diagram me-2"></i>المشاريع
                                        </h5>
                                        <p class="card-text display-6">0</p>
                                        <small>مشروع متابعة</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-success">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-donate me-2"></i>تبرعاتي
                                        </h5>
                                        <p class="card-text display-6">0</p>
                                        <small>إجمالي التبرعات</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-warning">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-hands-helping me-2"></i>تطوعاتي
                                        </h5>
                                        <p class="card-text display-6">0</p>
                                        <small>فرص تطوع</small>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-3 mb-3">
                                <div class="card text-white bg-secondary">
                                    <div class="card-body">
                                        <h5 class="card-title">
                                            <i class="fas fa-comments me-2"></i>تعليقاتي
                                        </h5>
                                        <p class="card-text display-6">0</p>
                                        <small>تعليق مضافة</small>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- إجراءات سريعة -->
                        <div class="row mt-4">
                            <div class="col-md-12">
                                <h5 class="mb-3">
                                    <i class="fas fa-bolt me-2"></i>إجراءات سريعة
                                </h5>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('projects.index') }}" class="btn btn-outline-primary">
                                        <i class="fas fa-search me-1"></i> استكشاف المشاريع
                                    </a>
                                    <a href="{{ route('projects.create') }}" class="btn btn-outline-success">
                                        <i class="fas fa-plus me-1"></i> اقتراح مشروع
                                    </a>
                                    <a href="{{ route('my-donations') }}" class="btn btn-outline-info">
                                        <i class="fas fa-donate me-1"></i> تبرعاتي
                                    </a>
                                    <a href="{{ route('my-volunteering') }}" class="btn btn-outline-warning">
                                        <i class="fas fa-hands-helping me-1"></i> تطوعاتي
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary">
                                        <i class="fas fa-user-edit me-1"></i> تعديل الملف الشخصي
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- المشاريع الموصى بها -->
                        <div class="row mt-5">
                            <div class="col-md-12">
                                <h5 class="mb-3">
                                    <i class="fas fa-star me-2"></i>مشاريع موصى بها لك
                                </h5>
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    لم يتم العثور على مشاريع موصى بها.
                                    <a href="{{ route('projects.index') }}" class="alert-link">تصفح جميع المشاريع</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection