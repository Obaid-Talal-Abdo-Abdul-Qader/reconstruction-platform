<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\User;
use App\Models\ProjectImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::with('institution');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('location', 'like', '%' . $request->search . '%');
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        if ($request->filled('institution')) {
            $query->where('institution_id', $request->institution);
        }

        $projects = $query->latest()->paginate(20);
        $institutions = User::where('user_type', 'institution')->get();

        return view('admin.projects.index', compact('projects', 'institutions', 'request'));
    }

    public function create()
    {
        $institutions = User::where('user_type', 'institution')->get();
        return view('admin.projects.create', compact('institutions'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:projects,title',
            'institution_id' => 'required|exists:users,id',
            'type' => 'required|in:school,house,road,hospital,other',
            'description' => 'required|string|min:100',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:start_date',
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|in:pending,active,completed,stopped',
            'budget' => 'nullable|numeric|min:0',
            'funder' => 'nullable|string|max:255',
            'executing_agency' => 'nullable|string|max:255',
            'features' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
            'images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->slug = Str::slug($request->title) . '-' . time();
        $project->institution_id = $request->institution_id;
        $project->type = $request->type;
        $project->description = $request->description;
        $project->location = $request->location;
        $project->latitude = $request->latitude;
        $project->longitude = $request->longitude;
        $project->start_date = $request->start_date;
        $project->expected_end_date = $request->expected_end_date;
        $project->progress = $request->progress;
        $project->status = $request->status;
        $project->budget = $request->budget;
        $project->funder = $request->funder;
        $project->executing_agency = $request->executing_agency;
        $project->features = $request->features;
        $project->is_featured = $request->has('is_featured');

        $project->save();

        // رفع الصور
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $key => $image) {
                $imageName = time() . '_' . $key . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $imagePath = 'uploads/projects/' . $imageName;

                $image->storeAs('uploads/projects', $imageName, 'public');

                $projectImage = new ProjectImage();
                $projectImage->project_id = $project->id;
                $projectImage->image_path = $imagePath;
                $projectImage->is_main = ($key == 0);
                $projectImage->order = $key;
                $projectImage->save();
            }
        }

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم إضافة المشروع بنجاح');
    }

    public function show(Project $project)
    {
        $project->load(['institution', 'images', 'donations.user', 'volunteerRequests.user', 'comments.user']);

        return view('admin.projects.show', compact('project'));
    }

    public function edit(Project $project)
    {
        $institutions = User::where('user_type', 'institution')->get();
        $project->load('images');

        return view('admin.projects.edit', compact('project', 'institutions'));
    }

    public function update(Request $request, Project $project)
    {
        $request->validate([
            'title' => 'required|string|max:255|unique:projects,title,' . $project->id,
            'institution_id' => 'required|exists:users,id',
            'type' => 'required|in:school,house,road,hospital,other',
            'description' => 'required|string|min:100',
            'location' => 'required|string|max:255',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'start_date' => 'required|date',
            'expected_end_date' => 'required|date|after:start_date',
            'progress' => 'required|integer|min:0|max:100',
            'status' => 'required|in:pending,active,completed,stopped',
            'budget' => 'nullable|numeric|min:0',
            'funder' => 'nullable|string|max:255',
            'executing_agency' => 'nullable|string|max:255',
            'features' => 'nullable|string',
            'is_featured' => 'nullable|boolean',
        ]);

        $project->title = $request->title;
        $project->institution_id = $request->institution_id;
        $project->type = $request->type;
        $project->description = $request->description;
        $project->location = $request->location;
        $project->latitude = $request->latitude;
        $project->longitude = $request->longitude;
        $project->start_date = $request->start_date;
        $project->expected_end_date = $request->expected_end_date;
        $project->progress = $request->progress;
        $project->status = $request->status;
        $project->budget = $request->budget;
        $project->funder = $request->funder;
        $project->executing_agency = $request->executing_agency;
        $project->features = $request->features;
        $project->is_featured = $request->has('is_featured');

        $project->save();

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم تحديث المشروع بنجاح');
    }

    public function destroy(Project $project)
    {
        // حذف الصور من التخزين
        foreach ($project->images as $image) {
            if (Storage::exists($image->image_path)) {
                Storage::delete($image->image_path);
            }
        }

        $project->delete();

        return redirect()->route('admin.projects.index')
            ->with('success', 'تم حذف المشروع بنجاح');
    }

    public function approve(Project $project)
    {
        $project->status = 'active';
        $project->save();

        // إرسال إشعار للمؤسسة
        // TODO: Send notification

        return redirect()->back()
            ->with('success', 'تمت الموافقة على المشروع');
    }

    public function reject(Project $project)
    {
        $project->status = 'stopped';
        $project->save();

        return redirect()->back()
            ->with('success', 'تم رفض المشروع');
    }

    public function toggleFeature(Project $project)
    {
        $project->is_featured = !$project->is_featured;
        $project->save();

        $status = $project->is_featured ? 'مميز' : 'غير مميز';

        return redirect()->back()
            ->with('success', 'تم تحديث حالة المشروع إلى ' . $status);
    }

    public function uploadImage(Request $request, Project $project)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048',
            'caption' => 'nullable|string|max:255',
            'is_main' => 'nullable|boolean',
        ]);

        $image = $request->file('image');
        $imageName = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
        $imagePath = 'uploads/projects/' . $imageName;

        $image->storeAs('uploads/projects', $imageName, 'public');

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
        if ($image->project_id != $project->id) {
            abort(403);
        }

        if (Storage::exists($image->image_path)) {
            Storage::delete($image->image_path);
        }

        $image->delete();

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
