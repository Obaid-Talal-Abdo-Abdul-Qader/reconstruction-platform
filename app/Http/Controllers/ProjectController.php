<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Donation;
use App\Models\VolunteerRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        try {
            // بناء الاستعلام الأساسي
            $query = $this->buildProjectsQuery($request);

            // الحصول على النتائج
            $projects = $query->paginate(12);

            // إحصائيات سريعة
            $stats = $this->getProjectsStats();

            // المشاريع المميزة
            $featuredProjects = $this->getFeaturedProjects();

            // قائمة المدن للفلترة (تعديل: استخدم location بدلاً من city)
            $cities = $this->getLocationsList();

            // أنواع المشاريع (تعديل: استخدم type بدلاً من project_type)
            $projectTypes = $this->getProjectTypesList();
        } catch (\Exception $e) {
            \Log::error('ProjectController error: ' . $e->getMessage());

            // في حالة الخطأ، عرض بيانات افتراضية
            $projects = Project::paginate(12);
            $stats = $this->getDefaultStats();
            $featuredProjects = collect();
            $cities = [];
            $projectTypes = [];
        }

        return view('projects.index', compact(
            'projects',
            'featuredProjects',
            'stats',
            'cities',
            'projectTypes',
            'request'
        ));
    }

    /**
     * إنشاء slug فريد من العنوان
     */
    private function createSlug($title)
    {
        $slug = Str::slug($title, '-', 'ar');

        // إذا كان العنوان فارغاً أو Slug غير مولد
        if (empty($slug)) {
            $slug = 'project-' . uniqid();
        }

        // التحقق من التكرار
        $count = Project::where('slug', 'LIKE', $slug . '%')->count();

        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }

        return $slug;
    }

    /**
     * بناء استعلام المشاريع
     */
    private function buildProjectsQuery(Request $request)
    {
        $query = Project::query();

        // التصفية حسب النوع (تعديل: استخدم type بدلاً من project_type)
        if ($request->filled('type')) {
            if (Schema::hasColumn('projects', 'type')) {
                $query->where('type', $request->type);
            }
        }

        // التصفية حسب الموقع (تعديل: استخدم location بدلاً من city)
        if ($request->filled('location')) {
            $location = $request->location;
            $query->where(function ($q) use ($location) {
                if (Schema::hasColumn('projects', 'location')) {
                    $q->where('location', 'like', '%' . $location . '%');
                }
            });
        }

        // التصفية حسب الحالة
        if ($request->filled('status')) {
            if (Schema::hasColumn('projects', 'status')) {
                $query->where('status', $request->status);
            }
        }

        // التصفية حسب نسبة الإنجاز (تعديل: استخدم progress بدلاً من completion_percentage)
        if ($request->filled('progress')) {
            if (Schema::hasColumn('projects', 'progress')) {
                $progress = $request->progress;
                switch ($progress) {
                    case '0-25':
                        $query->whereBetween('progress', [0, 25]);
                        break;
                    case '26-50':
                        $query->whereBetween('progress', [26, 50]);
                        break;
                    case '51-75':
                        $query->whereBetween('progress', [51, 75]);
                        break;
                    case '76-100':
                        $query->whereBetween('progress', [76, 100]);
                        break;
                }
            }
        }

        // البحث النصي
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                if (Schema::hasColumn('projects', 'title')) {
                    $q->where('title', 'like', '%' . $search . '%');
                }
                if (Schema::hasColumn('projects', 'description')) {
                    $q->orWhere('description', 'like', '%' . $search . '%');
                }
                if (Schema::hasColumn('projects', 'location')) {
                    $q->orWhere('location', 'like', '%' . $search . '%');
                }
            });
        }

        // الترتيب
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'popular':
                if (Schema::hasColumn('projects', 'views')) {
                    $query->orderBy('views', 'desc');
                }
                break;
            case 'progress':
                if (Schema::hasColumn('projects', 'progress')) {
                    $query->orderBy('progress', 'desc');
                }
                break;
            case 'donations':
                $query->withCount(['donations'])->orderBy('donations_count', 'desc');
                break;
            case 'ending':
                if (Schema::hasColumn('projects', 'expected_end_date')) {
                    $query->orderBy('expected_end_date', 'asc');
                }
                break;
            case 'rating':
                $query->withAvg('ratings', 'rating')->orderBy('ratings_avg_rating', 'desc');
                break;
            case 'volunteers':
                $query->withCount(['volunteerRequests'])->orderBy('volunteer_requests_count', 'desc');
                break;
            default:
                $query->latest();
        }

        // تحميل العلاقات
        if (Schema::hasColumn('projects', 'institution_id')) {
            $query->with(['institution']);
        }

        // تحميل الصور إذا كان الجدول موجوداً
        if (Schema::hasTable('project_images')) {
            $query->with(['images']);
        }

        return $query;
    }

    /**
     * الحصول على إحصائيات المشاريع
     */
    private function getProjectsStats()
    {
        $stats = [
            'active_projects' => 0,
            'completed_projects' => 0,
            'total_donations' => 0,
            'total_volunteers' => 0,
        ];

        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'status')) {
            $stats['active_projects'] = Project::where('status', 'active')->count();
            $stats['completed_projects'] = Project::where('status', 'completed')->count();
        }

        if (Schema::hasTable('donations')) {
            // التحقق من وجود حقل amount
            if (Schema::hasColumn('donations', 'amount')) {
                $stats['total_donations'] = Donation::when(
                    Schema::hasColumn('donations', 'status'),
                    function ($query) {
                        $query->where('status', 'approved');
                    }
                )->sum('amount');
            }
        }

        if (Schema::hasTable('volunteer_requests')) {
            // التحقق من وجود حقل status
            if (Schema::hasColumn('volunteer_requests', 'status')) {
                $stats['total_volunteers'] = VolunteerRequest::where('status', 'approved')->count();
            } else {
                $stats['total_volunteers'] = VolunteerRequest::count();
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

        if (Schema::hasColumn('projects', 'status')) {
            $query->whereIn('status', ['active', 'completed']);
        }

        if (Schema::hasColumn('projects', 'is_featured')) {
            $query->where('is_featured', true);
        }

        if (Schema::hasColumn('projects', 'institution_id')) {
            $query->with('institution');
        }

        // التحقق من وجود جدول الصور
        if (Schema::hasTable('project_images')) {
            $query->with(['images' => function ($query) {
                $query->limit(1);
            }]);
        }

        return $query->take(3)->get();
    }

    /**
     * الحصول على قائمة المواقع (تعديل: استخدم location بدلاً من city)
     */
    private function getLocationsList()
    {
        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'location')) {
            return Project::whereNotNull('location')
                ->where('location', '!=', '')
                ->distinct()
                ->pluck('location')
                ->sort()
                ->values()
                ->toArray();
        }

        return [];
    }

    /**
     * الحصول على قائمة أنواع المشاريع (تعديل: استخدم type بدلاً من project_type)
     */
    private function getProjectTypesList()
    {
        if (Schema::hasTable('projects') && Schema::hasColumn('projects', 'type')) {
            return Project::whereNotNull('type')
                ->where('type', '!=', '')
                ->distinct()
                ->pluck('type')
                ->sort()
                ->values()
                ->toArray();
        }

        return ['school', 'hospital', 'house', 'road'];
    }

    /**
     * إحصائيات افتراضية للاختبار
     */
    private function getDefaultStats()
    {
        return [
            'active_projects' => 8,
            'completed_projects' => 4,
            'total_donations' => 125000,
            'total_volunteers' => 32,
        ];
    }

    public function show($slug)
    {
        try {
            $project = Project::where('slug', $slug)
                ->orWhere('id', $slug)
                ->firstOrFail();

            // زيادة عدد المشاهدات إذا كان الحقل موجوداً
            if (Schema::hasColumn('projects', 'views')) {
                $project->increment('views');
            }

            // تحميل العلاقات
            $project->load(['institution', 'comments.user', 'ratings.user']);

            if (Schema::hasTable('project_images')) {
                $project->load('images');
            }

            if (Schema::hasTable('progress_reports')) {
                $project->load(['progressReports' => function ($query) {
                    $query->orderBy('created_at', 'desc')->limit(5);
                }]);
            }

            // المشاريع المشابهة
            $relatedProjects = $this->getRelatedProjects($project);

            return view('projects.show', compact('project', 'relatedProjects'));
        } catch (\Exception $e) {
            \Log::error('Project show error: ' . $e->getMessage());
            abort(404, 'المشروع غير موجود');
        }
    }

    /**
     * الحصول على المشاريع المشابهة
     */
    private function getRelatedProjects(Project $project)
    {
        $query = Project::where('id', '!=', $project->id);

        // إذا كان حقل type موجوداً (تعديل: استخدم type بدلاً من project_type)
        if (Schema::hasColumn('projects', 'type') && $project->type) {
            $query->where('type', $project->type);
        }

        // إذا كان حقل location موجوداً (تعديل: استخدم location بدلاً من city)
        if (Schema::hasColumn('projects', 'location') && $project->location) {
            $query->orWhere('location', 'like', '%' . $project->location . '%');
        }

        return $query->take(4)->get();
    }

    public function create()
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (!$user->isInstitution() && !$user->isAdmin()) {
            abort(403, 'ليس لديك صلاحية إضافة مشاريع');
        }

        return view('projects.create');
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        if (!$user->isInstitution() && !$user->isAdmin()) {
            abort(403, 'ليس لديك صلاحية إضافة مشاريع');
        }

        $validated = $this->validateProjectRequest($request);

        // تحويل الحقول من الفورم إلى حقول قاعدة البيانات
        $projectData = [
            'title' => $validated['title'],
            'slug' => $this->createSlug($validated['title']),
            'type' => $validated['project_type'], // تحويل project_type إلى type
            'description' => $validated['description'],
            'location' => $validated['city'] . ' - ' . $validated['address'], // دمج city و address
            'start_date' => $validated['start_date'],
            'expected_end_date' => $validated['expected_end_date'],
            'progress' => $validated['completion_percentage'] ?? 0, // تحويل completion_percentage إلى progress
            'status' => $validated['status'],
            'budget' => $validated['budget'] ?? null,
        ];

        // المؤسسة المنفذة
        if ($user->isInstitution()) {
            $projectData['institution_id'] = $user->id;
        }

        if ($user->isAdmin() && $request->filled('institution_id')) {
            $projectData['institution_id'] = $request->institution_id;
        }

        // إنشاء المشروع
        $project = Project::create($projectData);

        // رفع الصور إذا وجدت
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('project-images', 'public');
                $project->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('projects.show', $project->slug)
            ->with('success', 'تم إنشاء المشروع بنجاح');
    }

    /**
     * التحقق من صحة بيانات المشروع
     */
    private function validateProjectRequest(Request $request)
    {
        // الحقول في قاعدة البيانات: type, location, progress
        // الحقول في الفورم: project_type, city, completion_percentage

        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'project_type' => 'required|in:school,house,road,hospital,mosque,water,other', // نضيف القيم الجديدة
            'city' => 'required|string|max:100',
            'address' => 'required|string|max:500',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:start_date', // في DB مطلوب
            'completion_percentage' => 'nullable|integer|min:0|max:100',
            'budget' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,active,completed,stopped', // نستخدم نفس القيم في DB
        ];

        // الصور
        $rules['images.*'] = 'nullable|image|max:2048';

        return $request->validate($rules);
    }

    public function edit($slug)  // تغيير من Project $project إلى $slug
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $user = Auth::user();
        if (!$user->isAdmin() && $user->id != $project->institution_id) {
            abort(403, 'ليس لديك صلاحية تعديل هذا المشروع');
        }

        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, $slug)  // تغيير من Project $project إلى $slug
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $user = Auth::user();
        if (!$user->isAdmin() && $user->id != $project->institution_id) {
            abort(403, 'ليس لديك صلاحية تعديل هذا المشروع');
        }

        $validated = $this->validateProjectRequest($request);

        // تحويل الحقول إلى هيكل قاعدة البيانات
        $updateData = [
            'title' => $validated['title'],
            'type' => $validated['project_type'],
            'description' => $validated['description'],
            'location' => $validated['city'] . ' - ' . $validated['address'],
            'start_date' => $validated['start_date'],
            'expected_end_date' => $validated['expected_end_date'],
            'progress' => $validated['completion_percentage'] ?? 0,
            'status' => $validated['status'],
            'budget' => $validated['budget'] ?? null,
        ];

        // إذا تغير العنوان، نحدّث slug
        if ($project->title != $validated['title']) {
            $updateData['slug'] = $this->createSlug($validated['title']);
        }

        $project->update($updateData);

        // تحديث الصور
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('project-images', 'public');
                $project->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('projects.show', $project->slug)
            ->with('success', 'تم تحديث المشروع بنجاح');
    }

    public function destroy($slug)  // تغيير من Project $project إلى $slug
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $user = Auth::user();
        if (!$user->isAdmin()) {
            abort(403, 'ليس لديك صلاحية حذف المشاريع');
        }

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'تم حذف المشروع بنجاح');
    }

    public function search(Request $request)
    {
        $query = Project::query();

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                if (Schema::hasColumn('projects', 'title')) {
                    $q->where('title', 'like', '%' . $search . '%');
                }
                if (Schema::hasColumn('projects', 'description')) {
                    $q->orWhere('description', 'like', '%' . $search . '%');
                }
                if (Schema::hasColumn('projects', 'location')) {
                    $q->orWhere('location', 'like', '%' . $search . '%');
                }
            });
        }

        $projects = $query->paginate(12);

        return view('projects.search', compact('projects', 'request'));
    }

    // دالة إضافية: مشاريعي (للمؤسسات)
    public function myProjects(Request $request)
    {
        $user = Auth::user();

        if (!$user->isInstitution() && !$user->isAdmin()) {
            abort(403, 'ليس لديك صلاحية عرض مشاريعك');
        }

        $query = Project::query();

        if ($user->isInstitution()) {
            $query->where('institution_id', $user->id);
        }

        $projects = $query->latest()->paginate(10);

        return view('projects.my-projects', compact('projects'));
    }

    // دالة إضافية: المشاريع المعلقة (للمشرفين)
    public function pending()
    {
        $projects = Project::where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('projects.pending', compact('projects'));
    }

    // دالة إضافية: الموافقة على مشروع
    public function approve(Request $request, $slug)
    {
        $project = Project::where('slug', $slug)->firstOrFail();

        $project->update([
            'status' => 'active',
            'is_featured' => $request->has('featured')
        ]);

        return redirect()->route('projects.pending')
            ->with('success', 'تمت الموافقة على المشروع بنجاح');
    }
}
