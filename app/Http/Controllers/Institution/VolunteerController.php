<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\VolunteerRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $projects = $user->institutionProjects()->pluck('id');

        $query = VolunteerRequest::whereIn('project_id', $projects)
            ->with(['user', 'project']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('project')) {
            $query->where('project_id', $request->project);
        }

        $volunteers = $query->latest()->paginate(20);
        $institutionProjects = Project::where('institution_id', $user->id)->get();

        return view('institution.volunteers.index', compact('volunteers', 'institutionProjects', 'request'));
    }

    public function approve(VolunteerRequest $volunteer)
    {
        // التحقق من أن المشروع تابع للمؤسسة
        if ($volunteer->project->institution_id != Auth::id()) {
            abort(403);
        }

        $volunteer->status = 'approved';
        $volunteer->save();

        // إرسال إشعار للمتطوع
        // TODO: Send notification

        return redirect()->back()
            ->with('success', 'تم قبول طلب التطوع');
    }

    public function reject(VolunteerRequest $volunteer)
    {
        if ($volunteer->project->institution_id != Auth::id()) {
            abort(403);
        }

        $volunteer->status = 'rejected';
        $volunteer->save();

        return redirect()->back()
            ->with('success', 'تم رفض طلب التطوع');
    }

    public function show(VolunteerRequest $volunteer)
    {
        if ($volunteer->project->institution_id != Auth::id()) {
            abort(403);
        }

        return view('institution.volunteers.show', compact('volunteer'));
    }
}
