<?php

namespace App\Http\Controllers\Institution;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Donation;
use App\Models\VolunteerRequest;
use App\Models\ProjectReport;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class InstitutionController extends Controller
{
    public function dashboard()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        // استخدام projects() بدلاً من institutionProjects()
        $projects = $user->projects()->get();

        $statistics = [
            'total_projects' => $projects->count(),
            'active_projects' => $projects->where('status', 'active')->count(),
            'completed_projects' => $projects->where('status', 'completed')->count(),
            'pending_projects' => $projects->where('status', 'pending')->count(),
            'total_donations' => Donation::whereIn('project_id', $projects->pluck('id'))
                ->where('status', 'approved')
                ->sum('amount'),
            'total_volunteers' => VolunteerRequest::whereIn('project_id', $projects->pluck('id'))
                ->where('status', 'approved')
                ->count(),
            'average_progress' => $projects->avg('progress') ?: 0,
        ];

        $recentProjects = $projects->take(5);
        $recentDonations = Donation::whereIn('project_id', $projects->pluck('id'))
            ->with('user', 'project')
            ->latest()
            ->take(5)
            ->get();

        $pendingVolunteers = VolunteerRequest::whereIn('project_id', $projects->pluck('id'))
            ->where('status', 'pending')
            ->count();

        return view('institution.dashboard', compact(
            'user',
            'statistics',
            'recentProjects',
            'recentDonations',
            'pendingVolunteers'
        ));
    }

    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        return view('institution.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'required|string|max:20',
            'address' => 'required|string|max:500',
            'bio' => 'required|string|max:2000',
            'website' => 'nullable|url',
            'facebook' => 'nullable|url',
            'twitter' => 'nullable|url',
            'linkedin' => 'nullable|url',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->bio = $request->bio;
        $user->website = $request->website;
        $user->facebook = $request->facebook;
        $user->twitter = $request->twitter;
        $user->linkedin = $request->linkedin;

        if ($request->hasFile('avatar')) {
            if ($user->avatar && Storage::exists($user->avatar)) {
                Storage::delete($user->avatar);
            }

            $avatar = $request->file('avatar');
            $avatarName = time() . '_' . uniqid() . '.' . $avatar->getClientOriginalExtension();
            $avatarPath = 'uploads/institutions/' . $avatarName;

            $avatar->storeAs('uploads/institutions', $avatarName, 'public');
            $user->avatar = $avatarPath;
        }

        $user->save();

        return redirect()->route('institution.profile')
            ->with('success', 'تم تحديث ملف المؤسسة بنجاح');
    }

    public function reports()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        // استخدام projects() بدلاً من institutionProjects()
        $projects = $user->projects()->pluck('id');
        $reports = ProjectReport::whereIn('project_id', $projects)
            ->with('project')
            ->latest()
            ->paginate(10);

        return view('institution.reports.index', compact('reports'));
    }

    public function storeReport(Request $request)
    {
        $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'type' => 'required|in:monthly,quarterly,final',
            'report_date' => 'required|date',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:5120',
        ]);

        // التحقق من أن المشروع يتبع المؤسسة
        $project = Project::find($request->project_id);
        if ($project->institution_id != Auth::id()) {
            abort(403, 'هذا المشروع لا يتبع مؤسستك');
        }

        // استخدام create() بدلاً من new ProjectReport()
        $reportData = [
            'project_id' => $request->project_id,
            'user_id' => Auth::id(),
            'title' => $request->title,
            'type' => $request->type,
            'report_date' => $request->report_date,
            'is_public' => $request->has('is_public'),
        ];

        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = 'uploads/reports/' . $fileName;

            $file->storeAs('uploads/reports', $fileName, 'public');
            $reportData['file_path'] = $filePath;
        }

        ProjectReport::create($reportData);

        return redirect()->route('institution.reports')
            ->with('success', 'تم إضافة التقرير بنجاح');
    }

    public function statistics()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();
        // استخدام projects() بدلاً من institutionProjects()
        $projects = $user->projects()->withCount(['donations', 'volunteerRequests'])->get();

        $projectTypes = $projects->groupBy('type')->map->count();
        $projectStatuses = $projects->groupBy('status')->map->count();

        $monthlyDonations = Donation::whereIn('project_id', $projects->pluck('id'))
            ->where('status', 'approved')
            ->whereYear('created_at', date('Y'))
            ->selectRaw('MONTH(created_at) as month, SUM(amount) as total')
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('institution.statistics', compact(
            'user',
            'projects',
            'projectTypes',
            'projectStatuses',
            'monthlyDonations'
        ));
    }
}
