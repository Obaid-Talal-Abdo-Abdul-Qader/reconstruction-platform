<?php

namespace App\Http\Controllers;

use App\Models\VolunteerRequest;
use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VolunteerController extends Controller
{
    public function apply(Request $request, Project $project)
    {
        $request->validate([
            'message' => 'required|string|min:10|max:500',
            'start_date' => 'nullable|date|after:today',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        // التحقق من عدم وجود طلب سابق
        $existingRequest = VolunteerRequest::where('user_id', Auth::id())
            ->where('project_id', $project->id)
            ->first();

        if ($existingRequest) {
            return redirect()->back()
                ->with('error', 'لديك طلب تطوع سابق لهذا المشروع');
        }

        $volunteerRequest = new VolunteerRequest();
        $volunteerRequest->user_id = Auth::id();
        $volunteerRequest->project_id = $project->id;
        $volunteerRequest->message = $request->message;
        $volunteerRequest->start_date = $request->start_date;
        $volunteerRequest->end_date = $request->end_date;
        $volunteerRequest->status = 'pending';

        $volunteerRequest->save();

        return redirect()->route('projects.show', $project->slug)
            ->with('success', 'تم إرسال طلب التطوع بنجاح. في انتظار موافقة المؤسسة.');
    }

    public function myApplications()
    {
        $applications = VolunteerRequest::where('user_id', Auth::id())
            ->with('project.institution')
            ->latest()
            ->paginate(10);

        return view('volunteer.my-applications', compact('applications'));
    }

    public function availableProjects()
    {
        $projects = Project::where('status', 'active')
            ->whereDoesntHave('volunteerRequests', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->with('institution')
            ->latest()
            ->paginate(12);

        return view('volunteer.available-projects', compact('projects'));
    }
}
