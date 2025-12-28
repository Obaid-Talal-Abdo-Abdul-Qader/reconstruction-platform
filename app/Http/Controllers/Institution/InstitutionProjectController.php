<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class InstitutionProjectController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $projects = $user->projects()
            ->withCount(['donations', 'volunteerRequests', 'comments'])
            ->latest()
            ->paginate(10);

        return view('institution.projects.index', compact('projects'));
    }

    public function create()
    {
        return view('institution.projects.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:projects,title',
            'type' => 'required|in:school,house,road,hospital,other',
            'description' => 'required|string|min:100',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'required|date|after:today',
            'expected_end_date' => 'required|date|after:start_date',
            'budget' => 'nullable|numeric',
            'funder' => 'nullable|string|max:255',
            'executing_agency' => 'nullable|string|max:255',
            'features' => 'nullable|string',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->slug = Str::slug($request->title) . '-' . time();
        $project->type = $request->type;
        $project->description = $request->description;
        $project->location = $request->location;
        $project->latitude = $request->latitude;
        $project->longitude = $request->longitude;
        $project->start_date = $request->start_date;
        $project->expected_end_date = $request->expected_end_date;
        $project->budget = $request->budget;
        $project->funder = $request->funder;
        $project->executing_agency = $request->executing_agency;
        $project->features = $request->features;
        $project->institution_id = Auth::id();
        $project->status = 'pending'; // يحتاج موافقة المشرف

        $project->save();

        // رفع الصور إذا وجدت
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = time() . '_' . $key . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = 'uploads/projects/' . $imageName;

                $image->storeAs('uploads/projects', $imageName, 'public');

                $projectImage = new ProjectImage();
                $projectImage->project_id = $project->id;
                $projectImage->image_path = $imagePath;
                $projectImage->is_main = ($key == 0); // أول صورة تكون رئيسية
                $projectImage->order = $key;
                $projectImage->save();
            }
        }

        return redirect()->route('institution.projects.index')
            ->with('success', 'تم إضافة المشروع بنجاح. في انتظار الموافقة من الإدارة.');
    }

    public function show(Project $project)
    {
        // التحقق من أن المشروع يتبع المؤسسة
        if ($project->institution_id != Auth::id()) {
            abort(403, 'غير مصرح لك بالوصول لهذا المشروع');
        }

        $project->load(['images', 'donations.user', 'volunteerRequests.user', 'comments.user']);

        return view('institution.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        if ($project->institution_id != Auth::id()) {
            abort(403, 'غير مصرح لك بتعديل هذا المشروع');
        }

        if ($project->status == 'approved') {
            return redirect()->back()
                ->with('warning', 'لا يمكن تعديل المشروع بعد الموافقة عليه. الرجاء التواصل مع الإدارة.');
        }

        return view('institution.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        if ($project->institution_id != Auth::id()) {
            abort(403);
        }

        if ($project->status == 'approved') {
            return redirect()->back()
                ->with('warning', 'لا يمكن تعديل المشروع بعد الموافقة عليه.');
        }

        $request->validate([
            'title' => 'required|string|max:255|unique:projects,title,' . $project->id,
            'type' => 'required|in:school,house,road,hospital,other',
            'description' => 'required|string|min:100',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:start_date',
            'budget' => 'nullable|numeric|min:0',
            'funder' => 'nullable|string|max:255',
            'executing_agency' => 'nullable|string|max:255',
            'features' => 'nullable|string',
        ]);

        $project->title = $request->title;
        $project->type = $request->type;
        $project->description = $request->description;
        $project->location = $request->location;
        $project->latitude = $request->latitude;
        $project->longitude = $request->longitude;
        $project->start_date = $request->start_date;
        $project->expected_end_date = $request->expected_end_date;
        $project->budget = $request->budget;
        $project->funder = $request->funder;
        $project->executing_agency = $request->executing_agency;
        $project->features = $request->features;

        $project->save();

        return redirect()->route('institution.projects.index')
            ->with('success', 'تم تحديث المشروع بنجاح');
    }

    public function destroy(Project $project)
    {
        if ($project->institution_id != Auth::id()) {
            abort(403);
        }

        if ($project->status == 'approved') {
            return redirect()->back()
                ->with('warning', 'لا يمكن حذف مشروع بعد الموافقة عليه.');
        }

        // حذف الصور
        foreach ($project->images as $image) {
            if (Storage::exists($image->image_path)) {
                Storage::delete($image->image_path);
            }
            $image->delete();
        }

        $project->delete();

        return redirect()->route('institution.projects.index')
            ->with('success', 'تم حذف المشروع بنجاح');
    }

    public function updateProgress(Request $request, Project $project)
    {
        if ($project->institution_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'progress' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string|max:500',
        ]);

        $oldProgress = $project->progress;
        $project->progress = $request->progress;

        // إذا وصل الإنجاز إلى 100%، تحديث الحالة
        if ($project->progress == 100 && $project->status != 'completed') {
            $project->status = 'completed';
        } elseif ($project->progress > 0 && $project->status == 'pending') {
            $project->status = 'active';
        }

        $project->save();

        return redirect()->back()
            ->with('success', 'تم تحديث نسبة الإنجاز من ' . $oldProgress . '% إلى ' . $project->progress . '%');
    }

    public function uploadImage(Request $request, Project $project)
    {
        if ($project->institution_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'caption' => 'nullable|string|max:255',
            'is_main' => 'nullable|boolean',
        ]);

        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = 'uploads/projects/' . $imageName;

        $image->storeAs('uploads/projects', $imageName, 'public');

        // إذا تم تحديد الصورة كرئيسية، إلغاء رئيسية جميع الصور الأخرى
        if ($request->has('is_main')) {
            ProjectImage::where('project_id', $project->id)->update(['is_main' => false]);
        }

        $projectImage = new ProjectImage();
        $projectImage->project_id = $project->id;
        $projectImage->image_path = $imagePath;
        $projectImage->caption = $request->caption;
        $projectImage->is_main = $request->has('is_main');
        $projectImage->order = ProjectImage::where('project_id', $project->id)->count();
        $projectImage->save();

        return redirect()->back()
            ->with('success', 'تم رفع الصورة بنجاح');
    }

    public function deleteImage(Project $project, ProjectImage $image)
    {
        if ($project->institution_id != Auth::id() || $image->project_id != $project->id) {
            abort(403);
        }

        // حذف الملف من التخزين
        if (Storage::exists($image->image_path)) {
            Storage::delete($image->image_path);
        }

        $image->delete();

        // إذا كانت الصورة المحذوفة هي الرئيسية، جعل أول صورة رئيسية
        if ($image->is_main) {
            $firstImage = ProjectImage::where('project_id', $project->id)->first();
            if ($firstImage) {
                $firstImage->is_main = true;
                $firstImage->save();
            }
        }

        return redirect()->back()
            ->with('success', 'تم حذف الصورة بنجاح');
    }
}
