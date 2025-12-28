<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use App\Models\Donation;
use App\Models\VolunteerRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;

class HomeController extends Controller
{
    public function index()
    {
        try {
            // إحصائيات المنصة مع التحقق من وجود الجداول
            $stats = $this->getPlatformStats();

            // المشاريع المميزة
            $featuredProjects = $this->getFeaturedProjects();

            // أحدث المشاريع
            $latestProjects = $this->getLatestProjects();

            // أنواع المشاريع
            $projectTypes = $this->getProjectTypes();

            // المؤسسات المشاركة
            $institutions = $this->getInstitutions();
        } catch (\Exception $e) {
            // في حالة وجود أخطاء
            \Log::error('HomeController error: ' . $e->getMessage());

            $stats = $this->getDefaultStats();
            $featuredProjects = collect();
            $latestProjects = collect();
            $projectTypes = $this->getDefaultProjectTypes();
            $institutions = collect();
        }

        // الشهادات (ثابتة للاختبار)
        $testimonials = $this->getTestimonials();

        return view('home', compact(
            'stats',
            'featuredProjects',
            'latestProjects',
            'projectTypes',
            'institutions',
            'testimonials'
        ));
    }

    /**
     * الحصول على إحصائيات المنصة
     */
    private function getPlatformStats()
    {
        $stats = [
            'total_projects' => 0,
            'active_projects' => 0,
            'completed_projects' => 0,
            'total_donations' => 0,
            'total_donors' => 0,
            'total_volunteers' => 0,
            'total_institutions' => 0,
        ];

        // التحقق من وجود الجداول أولاً
        if (Schema::hasTable('projects')) {
            $stats['total_projects'] = Project::count();

            // التحقق من وجود حقل status
            if (Schema::hasColumn('projects', 'status')) {
                $stats['active_projects'] = Project::where('status', 'active')->count();
                $stats['completed_projects'] = Project::where('status', 'completed')->count();
            }
        }

        if (Schema::hasTable('donations')) {
            $stats['total_donations'] = Donation::sum('amount') ?? 0;

            if (Schema::hasColumn('donations', 'user_id')) {
                $stats['total_donors'] = Donation::distinct('user_id')->count('user_id') ?? 0;
            }
        }

        if (Schema::hasTable('volunteer_requests')) {
            if (Schema::hasColumn('volunteer_requests', 'user_id')) {
                $stats['total_volunteers'] = VolunteerRequest::distinct('user_id')->count('user_id') ?? 0;
            }
        }

        if (Schema::hasTable('users')) {
            if (Schema::hasColumn('users', 'user_type')) {
                $stats['total_institutions'] = User::where('user_type', 'institution')->count();
            }
        }

        return $stats;
    }

    /**
     * الحصول على المشاريع المميزة
     */
    private function getFeaturedProjects()
    {
        $query = Project::query();

        // التحقق من وجود حقل status
        if (Schema::hasColumn('projects', 'status')) {
            $query->where('status', 'active');
        }

        // التحقق من وجود حقل is_featured
        if (Schema::hasColumn('projects', 'is_featured')) {
            $query->where('is_featured', true);
        }

        // تحميل العلاقات إذا كانت موجودة
        if (Schema::hasColumn('projects', 'institution_id')) {
            $query->with(['institution']);
        }

        // عدادات التبرعات والتطوع إذا كانت الجداول موجودة
        if (Schema::hasTable('donations')) {
            $query->withCount(['donations']);
        }

        if (Schema::hasTable('volunteer_requests')) {
            $query->withCount(['volunteerRequests']);
        }

        return $query->orderBy('created_at', 'desc')->take(6)->get();
    }

    /**
     * الحصول على أحدث المشاريع
     */
    private function getLatestProjects()
    {
        $query = Project::query();

        if (Schema::hasColumn('projects', 'status')) {
            $query->where('status', 'active');
        }

        if (Schema::hasColumn('projects', 'institution_id')) {
            $query->with(['institution']);
        }

        // تحميل الصور إذا كان هناك جدول images
        if (Schema::hasTable('project_images')) {
            $query->with(['images']);
        }

        return $query->orderBy('created_at', 'desc')->take(8)->get();
    }

    /**
     * الحصول على أنواع المشاريع
     */
    private function getProjectTypes()
    {
        $types = [
            [
                'type' => 'school',
                'name' => 'المدارس',
                'icon' => 'fas fa-school',
                'count' => 0,
                'description' => 'إعادة بناء المدارس والمرافق التعليمية'
            ],
            [
                'type' => 'hospital',
                'name' => 'المستشفيات',
                'icon' => 'fas fa-hospital',
                'count' => 0,
                'description' => 'تأهيل المرافق الصحية والمستشفيات'
            ],
            [
                'type' => 'house',
                'name' => 'المساكن',
                'icon' => 'fas fa-home',
                'count' => 0,
                'description' => 'بناء وإعادة تأهيل المساكن للمتضررين'
            ],
            [
                'type' => 'road',
                'name' => 'الطرق',
                'icon' => 'fas fa-road',
                'count' => 0,
                'description' => 'إصلاح وتأهيل الطرق والجسور'
            ],
        ];

        // فقط إذا كان حقل project_type موجوداً
        if (Schema::hasColumn('projects', 'project_type')) {
            foreach ($types as &$type) {
                $type['count'] = Project::where('project_type', $type['type'])
                    ->when(Schema::hasColumn('projects', 'status'), function ($query) {
                        $query->where('status', 'active');
                    })
                    ->count();
            }
        }

        return $types;
    }

    /**
     * الحصول على المؤسسات المشاركة
     */
    private function getInstitutions()
    {
        $query = User::query();

        if (Schema::hasColumn('users', 'user_type')) {
            $query->where('user_type', 'institution');
        }

        // عد المشاريع النشطة إذا كانت العلاقة موجودة
        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'institution_id')) {
            $query->withCount(['projects as active_projects_count' => function ($query) {
                if (Schema::hasColumn('projects', 'status')) {
                    $query->where('status', 'active');
                }
            }]);
        }

        return $query->orderBy('created_at', 'desc')->take(8)->get();
    }

    /**
     * إحصائيات افتراضية للاختبار
     */
    private function getDefaultStats()
    {
        return [
            'total_projects' => 12,
            'active_projects' => 8,
            'completed_projects' => 4,
            'total_donations' => 150000,
            'total_donors' => 45,
            'total_volunteers' => 28,
            'total_institutions' => 6,
        ];
    }

    /**
     * أنواع المشاريع الافتراضية
     */
    private function getDefaultProjectTypes()
    {
        return [
            [
                'type' => 'school',
                'name' => 'المدارس',
                'icon' => 'fas fa-school',
                'count' => 4,
                'description' => 'إعادة بناء المدارس والمرافق التعليمية'
            ],
            [
                'type' => 'hospital',
                'name' => 'المستشفيات',
                'icon' => 'fas fa-hospital',
                'count' => 3,
                'description' => 'تأهيل المرافق الصحية والمستشفيات'
            ],
            [
                'type' => 'house',
                'name' => 'المساكن',
                'icon' => 'fas fa-home',
                'count' => 8,
                'description' => 'بناء وإعادة تأهيل المساكن للمتضررين'
            ],
            [
                'type' => 'road',
                'name' => 'الطرق',
                'icon' => 'fas fa-road',
                'count' => 5,
                'description' => 'إصلاح وتأهيل الطرق والجسور'
            ],
        ];
    }

    /**
     * الشهادات
     */
    private function getTestimonials()
    {
        return [
            [
                'name' => 'أحمد محمد',
                'role' => 'متبرع',
                'avatar' => 'https://randomuser.me/api/portraits/men/32.jpg',
                'content' => 'من خلال هذه المنصة استطعت أن أتابع تبرعاتي وأرى تأثيرها المباشر على أرض الواقع.',
                'rating' => 5
            ],
            [
                'name' => 'سارة أحمد',
                'role' => 'متطوعة',
                'avatar' => 'https://randomuser.me/api/portraits/women/44.jpg',
                'content' => 'ساهمت في مشروع بناء مدرسة عبر التطوع، وكانت تجربة رائعة.',
                'rating' => 5
            ],
            [
                'name' => 'مؤسسة الأمل الخيرية',
                'role' => 'مؤسسة مشاركة',
                'avatar' => 'https://cdn-icons-png.flaticon.com/512/2098/2098402.png',
                'content' => 'المنصة ساعدتنا في إدارة مشاريعنا بكفاءة وزيادة التفاعل مع المجتمع.',
                'rating' => 4
            ],
        ];
    }

    public function howToContribute()
    {
        $steps = [
            [
                'title' => 'التسجيل في المنصة',
                'description' => 'أنشئ حسابك الشخصي في المنصة',
                'features' => ['إنشاء حساب مجاني', 'اختر نوع حسابك', 'أكمل معلوماتك الشخصية']
            ],
            [
                'title' => 'استكشاف المشاريع',
                'description' => 'تصفح المشاريع المتاحة في منطقتك',
                'features' => ['فلترة حسب الموقع', 'فلترة حسب النوع', 'متابعة المشاريع المفضلة']
            ],
            [
                'title' => 'اختر طريقة المساهمة',
                'description' => 'اختر الطريقة المناسبة لك للمساهمة',
                'features' => ['تبرع مالي', 'تطوع بالعمل', 'مشاركة المواد']
            ],
            [
                'title' => 'تابع تقدم المشروع',
                'description' => 'راقب تقدم المشروع الذي ساهمت فيه',
                'features' => ['تقارير دورية', 'صور التقدم', 'إشعارات التحديثات']
            ]
        ];

        $contributionTypes = [
            [
                'title' => 'التبرع المالي',
                'description' => 'ساهم مادياً في دعم مشاريع إعادة الإعمار',
                'icon' => 'fas fa-donate',
                'color' => '#28a745',
                'features' => ['تبرع آمن عبر الإنترنت', 'اختر المبلغ المناسب', 'تابع أثر تبرعك'],
                'button_text' => 'تبرع الآن',
                'button_link' => route('projects.index')
            ],
            [
                'title' => 'التطوع بالعمل',
                'description' => 'ساهم بوقتك ومهاراتك في المشاريع',
                'icon' => 'fas fa-hands-helping',
                'color' => '#17a2b8',
                'features' => ['فرص تطوع متنوعة', 'جدولة مرنة', 'شهادات مشاركة'],
                'button_text' => 'تطوع الآن',
                'button_link' => route('projects.index')
            ],
            [
                'title' => 'المساهمة العينية',
                'description' => 'تبرع بالمواد والأدوات اللازمة',
                'icon' => 'fas fa-tools',
                'color' => '#ffc107',
                'features' => ['مواد بناء', 'أثاث', 'معدات', 'مواد طبية'],
                'button_text' => 'عرض الاحتياجات',
                'button_link' => route('projects.index')
            ]
        ];

        return view('pages.how-to-contribute', compact('steps', 'contributionTypes'));
    }
    public function about()
    {
        $team = [
            [
                'name' => 'عبيد طلال عبدو عبد القادر',
                'role' => 'مطور المنصة',
                'avatar' => 'https://ui-avatars.com/api/?name=عبيد+طلال&background=667eea&color=fff&size=200',
                'bio' => 'مطور ومصمم المنصة، مهتم بتطوير حلول تقنية تخدم المجتمع'
            ],
        ];

        $values = [
            [
                'title' => 'الشفافية',
                'description' => 'نؤمن بأن الشفافية هي أساس الثقة. كل تبرع ومشروع يتم متابعته ورفع تقارير دورية عنه.',
                'icon' => 'fas fa-eye'
            ],
            [
                'title' => 'المساءلة',
                'description' => 'نلتزم بالمساءلة تجاه المتبرعين والمتطوعين والمجتمع. كل قرار وكل ريال يحاسب عليه.',
                'icon' => 'fas fa-balance-scale'
            ],
            [
                'title' => 'التأثير',
                'description' => 'نسعى لتحقيق تأثير حقيقي وملموس في المجتمع من خلال مشاريع إعادة الإعمار المدروسة.',
                'icon' => 'fas fa-bullseye'
            ],
            [
                'title' => 'الشراكة',
                'description' => 'نعمل مع المؤسسات والجهات المحلية لضمان تنفيذ المشاريع بأعلى معايير الجودة.',
                'icon' => 'fas fa-handshake'
            ],
        ];

        return view('pages.about', compact('team', 'values'));
    }

    public function contact()
    {
        return view('pages.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
        ]);

        return redirect()->route('contact')
            ->with('success', 'شكراً لتواصلك معنا. سنرد عليك في أقرب وقت ممكن.');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isInstitution()) {
            return redirect()->route('institution.dashboard');
        } elseif ($user->isVolunteer()) {
            return redirect()->route('volunteer.dashboard');
        } else {
            // بدلاً من dashboard.citizen، أرسلهم إلى صفحة المشاريع
            return redirect()->route('projects.index')
                ->with('info', 'مرحباً بك ' . $user->name . '! يمكنك استكشاف المشاريع والمساهمة فيها.');

            // أو استخدم صفحة عامة
            // return view('dashboard.index', compact('user'));
        }
    }

    public function institutions()
    {
        $query = User::where('user_type', 'institution');

        // فلترة حسب البحث
        if (request()->has('search') && request('search') != '') {
            $search = request('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                    ->orWhere('institution_name', 'like', '%' . $search . '%')
                    ->orWhere('email', 'like', '%' . $search . '%');
            });
        }

        // فلترة حسب نوع المؤسسة
        if (request()->has('type') && request('type') != '') {
            $query->where('institution_type', request('type'));
        }

        // ترتيب حسب أحدث إضافة
        $query->latest();

        $institutions = $query->paginate(12);

        return view('pages.institutions', compact('institutions'));
    }

    public function institutionProfile($id)
    {
        $institution = User::where('user_type', 'institution')
            ->where('id', $id)
            ->firstOrFail();

        $projects = $institution->projects()
            ->orderBy('created_at', 'desc')
            ->paginate(6);

        return view('pages.institution-profile', compact('institution', 'projects'));
    }

    public function storeFeedback(Request $request)
    {
        $request->validate([
            'type' => 'required|in:complaint,suggestion',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|min:10',
            'project_id' => 'nullable|exists:projects,id',
        ]);

        return redirect()->back()
            ->with('success', 'شكراً لك. تم استلام رسالتك وسيتم الرد عليها في أقرب وقت.');
    }
}
