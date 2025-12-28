<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\VolunteerController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\ResetPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// الصفحة الرئيسية
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| مسارات خاصة (يجب أن تأتي قبل المسارات العامة)
|--------------------------------------------------------------------------
*/
// إضافة مشروع - مسار محدد
Route::get('/projects/create', [ProjectController::class, 'create'])->name('projects.create');
Route::post('/projects', [ProjectController::class, 'store'])->name('projects.store');

/*
|--------------------------------------------------------------------------
| مسارات المشاريع العامة
|--------------------------------------------------------------------------
*/
Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{slug}', [ProjectController::class, 'show'])->name('projects.show');
Route::get('/search', [ProjectController::class, 'search'])->name('projects.search');

// صفحات المؤسسات
Route::get('/institutions', [HomeController::class, 'institutions'])->name('institutions.index');
Route::get('/institutions/{id}', [HomeController::class, 'institutionProfile'])->name('institutions.show');

// الشكاوى والاقتراحات
Route::post('/feedback', [HomeController::class, 'storeFeedback'])->name('feedback.store');

// صفحة كيفية المساهمة
Route::get('/how-to-contribute', [HomeController::class, 'howToContribute'])->name('how-to-contribute');

// صفحات ثابتة
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'sendContact'])->name('contact.send');

/*
|--------------------------------------------------------------------------
| Auth Routes
|--------------------------------------------------------------------------
*/
// مسارات المصادقة المخصصة بدلاً من Auth::routes()
Route::middleware('guest')->group(function () {
    // تسجيل الدخول
    Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [LoginController::class, 'login']);

    // تسجيل حساب جديد
    Route::get('register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('register', [RegisterController::class, 'register']);

    // استعادة كلمة المرور
    Route::get('password/reset', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('password/email', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');
    Route::get('password/reset/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('password/reset', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// تسجيل الخروج
Route::post('logout', [LoginController::class, 'logout'])->name('logout');

// تأكيد البريد الإلكتروني
Route::middleware(['auth'])->group(function () {
    Route::get('email/verify', 'App\Http\Controllers\Auth\VerificationController@show')->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', 'App\Http\Controllers\Auth\VerificationController@verify')->name('verification.verify');
    Route::post('email/resend', 'App\Http\Controllers\Auth\VerificationController@resend')->name('verification.resend');
});

/*
|--------------------------------------------------------------------------
| مسارات المستخدمين المسجلين
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // البروفايل
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');

    // تبرعاتي
    Route::get('/my-donations', [DonationController::class, 'myDonations'])->name('my-donations');

    // تطوعاتي
    Route::get('/my-volunteering', [VolunteerController::class, 'myVolunteering'])->name('my-volunteering');

    // المساهمة في المشاريع
    Route::post('/donate/{slug}', [DonationController::class, 'store'])->name('donate.store');
    Route::post('/volunteer/apply/{slug}', [VolunteerController::class, 'apply'])->name('volunteer.apply');

    // التعليقات
    Route::post('/comments/{slug}', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

    // إشعاراتي
    Route::get('/notifications', [HomeController::class, 'notifications'])->name('notifications');
    Route::post('/notifications/{id}/read', [HomeController::class, 'markNotificationAsRead'])->name('notifications.read');

    /*
    |--------------------------------------------------------------------------
    | مسارات إدارة المشاريع المحمية
    |--------------------------------------------------------------------------
    */
    // مسارات التعديل والحذف
    Route::get('/projects/{slug}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('/projects/{slug}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('/projects/{slug}', [ProjectController::class, 'destroy'])->name('projects.destroy');

    // مشاريعي (للمؤسسات)
    Route::middleware(['role:institution|admin'])->group(function () {
        Route::get('/my-projects', [ProjectController::class, 'myProjects'])->name('projects.my');
    });

    // للمشرفين فقط
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/projects/pending', [ProjectController::class, 'pending'])->name('projects.pending');
        Route::post('/projects/{slug}/approve', [ProjectController::class, 'approve'])->name('projects.approve');
    });
});

/*
|--------------------------------------------------------------------------
| مسارات الأدوار المختلفة
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    require __DIR__ . '/admin.php';
});

Route::prefix('institution')->name('institution.')->middleware(['auth', 'role:institution'])->group(function () {
    require __DIR__ . '/institution.php';
});

Route::prefix('volunteer')->name('volunteer.')->middleware(['auth', 'role:volunteer'])->group(function () {
    require __DIR__ . '/volunteer.php';
});

// للزوار (بدون تسجيل دخول) - نسخة بديلة
Route::get('/projects-public', [ProjectController::class, 'publicIndex'])->name('projects.public');
Route::get('/projects-public/{slug}', [ProjectController::class, 'publicShow'])->name('projects.public.show');
Route::get('/how-to-contribute', [HomeController::class, 'howToContribute'])->name('how-to-contribute');
Route::get('/institutions', [HomeController::class, 'institutions'])->name('institutions.index');
Route::get('/institutions/{id}', [HomeController::class, 'institutionProfile'])->name('institutions.show');
// صفحة الاختبار
Route::get('/test-report', function () {
    try {
        // اختبار نموذج ProjectReport
        $report = \App\Models\ProjectReport::create([
            'project_id' => 1,
            'user_id' => 1,
            'title' => 'تقرير اختباري',
            'content' => 'محتوى التقرير الاختباري',
            'type' => 'monthly',
            'report_date' => now(),
            'is_public' => true
        ]);

        echo "تم إنشاء تقرير بنجاح!<br>";
        echo "ID: " . $report->id . "<br>";
        echo "العنوان: " . $report->title . "<br>";
        echo "المحتوى: " . $report->content . "<br>";

        return "تم الاختبار بنجاح!";
    } catch (\Exception $e) {
        return "خطأ: " . $e->getMessage();
    }
});
