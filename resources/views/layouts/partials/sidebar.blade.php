<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" class="brand-link">
        <i class="fas fa-building brand-image img-circle elevation-3"></i>
        <span class="brand-text font-weight-light">منصة إعادة الإعمار</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel (optional) -->
        @auth
            <div class="user-panel mt-3 pb-3 mb-3 d-flex">
                <div class="image">
                    <img src="{{ Auth::user()->avatar_url }}" class="img-circle elevation-2" alt="صورة المستخدم">
                </div>
                <div class="info">
                    <a href="{{ route('profile.edit') }}" class="d-block">{{ Auth::user()->name }}</a>
                    <small class="text-muted">{{ Auth::user()->user_type }}</small>
                </div>
            </div>
        @endauth

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <!-- الرئيسية -->
                <li class="nav-item">
                    <a href="{{ route('home') }}" class="nav-link">
                        <i class="nav-icon fas fa-home"></i>
                        <p>الرئيسية</p>
                    </a>
                </li>

                <!-- للمستخدمين المسجلين -->
                @auth
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="nav-icon fas fa-tachometer-alt"></i>
                            <p>لوحة التحكم</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('profile.edit') }}" class="nav-link">
                            <i class="nav-icon fas fa-user"></i>
                            <p>الملف الشخصي</p>
                        </a>
                    </li>

                    <!-- المشاريع -->
                    <li class="nav-header">المشاريع</li>
                    <li class="nav-item">
                        <a href="{{ route('projects.index') }}" class="nav-link">
                            <i class="nav-icon fas fa-project-diagram"></i>
                            <p>استعراض المشاريع</p>
                        </a>
                    </li>

                    <!-- حسب الدور -->
                    @if(Auth::user()->isAdmin())
                        <li class="nav-header">لوحة المشرف</li>
                        <li class="nav-item">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link">
                                <i class="nav-icon fas fa-cogs"></i>
                                <p>إدارة النظام</p>
                            </a>
                        </li>
                    @endif

                    @if(Auth::user()->isInstitution())
                        <li class="nav-header">لوحة المؤسسة</li>
                        <li class="nav-item">
                            <a href="{{ route('institution.dashboard') }}" class="nav-link">
                                <i class="nav-icon fas fa-building"></i>
                                <p>مشاريعي</p>
                            </a>
                        </li>
                    @endif

                    @if(Auth::user()->isVolunteer())
                        <li class="nav-header">لوحة المتطوع</li>
                        <li class="nav-item">
                            <a href="{{ route('volunteer.dashboard') }}" class="nav-link">
                                <i class="nav-icon fas fa-hands-helping"></i>
                                <p>تطوعاتي</p>
                            </a>
                        </li>
                    @endif

                @endauth

                <!-- للزوار -->
                @guest
                    <li class="nav-header">الزوار</li>
                    <li class="nav-item">
                        <a href="{{ route('login') }}" class="nav-link">
                            <i class="nav-icon fas fa-sign-in-alt"></i>
                            <p>تسجيل الدخول</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('register') }}" class="nav-link">
                            <i class="nav-icon fas fa-user-plus"></i>
                            <p>تسجيل جديد</p>
                        </a>
                    </li>
                @endguest

                <!-- روابط عامة -->
                <li class="nav-header">عام</li>
                <li class="nav-item">
                    <a href="{{ route('about') }}" class="nav-link">
                        <i class="nav-icon fas fa-info-circle"></i>
                        <p>عن المنصة</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="{{ route('contact') }}" class="nav-link">
                        <i class="nav-icon fas fa-envelope"></i>
                        <p>اتصل بنا</p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>