<?php

// app/Policies/ProjectPolicy.php
namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    public function viewAny(User $user)
    {
        return true; // الجميع يمكنهم رؤية المشاريع
    }

    public function view(User $user, Project $project)
    {
        // المشروع معتمد أو المستخدم هو مالكه أو أدمن
        return $project->approved_by_admin
            || $user->id === $project->institution_id
            || $user->hasRole('admin');
    }

    public function create(User $user)
    {
        // المؤسسات والأدمن فقط يمكنهم الإنشاء
        return $user->hasAnyRole(['institution', 'admin']);
    }

    public function update(User $user, Project $project)
    {
        // المالك أو الأدمن فقط
        return $user->id === $project->institution_id
            || $user->hasRole('admin');
    }

    public function delete(User $user, Project $project)
    {
        return $user->hasRole('admin');
    }
}
