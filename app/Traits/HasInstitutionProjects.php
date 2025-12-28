<?php

namespace App\Traits;

use App\Models\Project;

trait HasInstitutionProjects
{
    /**
     * علاقة مشاريع المؤسسة
     */
    public function institutionProjects()
    {
        return $this->hasMany(Project::class, 'institution_id');
    }

    /**
     * تبرعات المؤسسة
     */
    public function institutionDonations()
    {
        return \App\Models\Donation::whereIn('project_id', $this->institutionProjects()->pluck('id'));
    }

    /**
     * متطوعي المؤسسة
     */
    public function institutionVolunteers()
    {
        return \App\Models\VolunteerRequest::whereIn('project_id', $this->institutionProjects()->pluck('id'));
    }

    /**
     * تقارير المؤسسة
     */
    public function institutionReports()
    {
        return \App\Models\ProjectReport::whereIn('project_id', $this->institutionProjects()->pluck('id'));
    }

    /**
     * إحصائيات المؤسسة
     */
    public function getInstitutionStatisticsAttribute()
    {
        $projects = $this->institutionProjects()->get();

        return [
            'total_projects' => $projects->count(),
            'active_projects' => $projects->where('status', 'active')->count(),
            'completed_projects' => $projects->where('status', 'completed')->count(),
            'pending_projects' => $projects->where('status', 'pending')->count(),
            'total_donations' => $this->institutionDonations()->where('status', 'approved')->sum('amount'),
            'total_volunteers' => $this->institutionVolunteers()->where('status', 'approved')->count(),
            'average_progress' => $projects->avg('progress') ?: 0,
        ];
    }
}
