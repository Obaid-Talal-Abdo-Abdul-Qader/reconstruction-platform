<?php

// @formatter:off
// phpcs:ignoreFile
/**
 * A helper file for your Eloquent Models
 * Copy the phpDocs from this file to the correct Model,
 * And remove them from this file, to prevent double declarations.
 *
 * @author Barry vd. Heuvel <barryvdh@gmail.com>
 */


namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $project_id
 * @property int|null $parent_id
 * @property string $content
 * @property int $likes
 * @property int $dislikes
 * @property bool $is_approved
 * @property bool $is_reported
 * @property int $report_count
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $time_ago
 * @property-read Comment|null $parent
 * @property-read \App\Models\Project $project
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Comment> $replies
 * @property-read int|null $replies_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereDislikes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereIsApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereIsReported($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereLikes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereParentId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereReportCount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Comment whereUserId($value)
 */
	class Comment extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $display_name
 * @property-read mixed $formatted_amount
 * @property-read mixed $status_label
 * @property-read mixed $type_label
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Donation newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Donation newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Donation query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Donation whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Donation whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Donation whereUpdatedAt($value)
 */
	class Donation extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int|null $user_id
 * @property string|null $name
 * @property string|null $email
 * @property string $type
 * @property string $subject
 * @property string $message
 * @property string $status
 * @property string|null $admin_notes
 * @property int|null $assigned_to
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\User|null $assignedTo
 * @property-read mixed $status_label
 * @property-read mixed $type_label
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereAdminNotes($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereAssignedTo($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereMessage($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereSubject($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Feedback whereUserId($value)
 */
	class Feedback extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $user_id
 * @property int $institution_id
 * @property int $rating
 * @property string|null $comment
 * @property string $aspect
 * @property bool $is_approved
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $aspect_label
 * @property-read \App\Models\User $institution
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereAspect($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereComment($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereInstitutionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereIsApproved($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereRating($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|InstitutionRating whereUserId($value)
 */
	class InstitutionRating extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $title
 * @property string $slug
 * @property string $type
 * @property string $description
 * @property string $location
 * @property numeric|null $latitude
 * @property numeric|null $longitude
 * @property \Illuminate\Support\Carbon $start_date
 * @property \Illuminate\Support\Carbon $expected_end_date
 * @property int $progress
 * @property string $status
 * @property int $institution_id
 * @property string|null $funder
 * @property string|null $executing_agency
 * @property numeric|null $budget
 * @property numeric $collected_amount
 * @property string|null $features
 * @property bool $is_featured
 * @property int $views
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Comment> $allComments
 * @property-read int|null $all_comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Donation> $approvedDonations
 * @property-read int|null $approved_donations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VolunteerRequest> $approvedVolunteers
 * @property-read int|null $approved_volunteers_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Comment> $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Donation> $donations
 * @property-read int|null $donations_count
 * @property-read mixed $average_rating
 * @property-read mixed $days_remaining
 * @property-read mixed $rating_count
 * @property-read mixed $type_label
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectImage> $images
 * @property-read int|null $images_count
 * @property-read \App\Models\User $institution
 * @property-read \App\Models\ProjectImage|null $mainImage
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectReport> $publicReports
 * @property-read int|null $public_reports_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Rating> $ratings
 * @property-read int|null $ratings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectReport> $reports
 * @property-read int|null $reports_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VolunteerRequest> $volunteerRequests
 * @property-read int|null $volunteer_requests_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project featured()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereBudget($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereCollectedAmount($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereExecutingAgency($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereExpectedEndDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereFeatures($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereFunder($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereInstitutionId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereIsFeatured($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereLatitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereLocation($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereLongitude($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereProgress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereSlug($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereStartDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project whereViews($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project withLocation($location)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project withStatus($status)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Project withType($type)
 */
	class Project extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $image_url
 * @property-read \App\Models\Project|null $project
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectImage newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectImage newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectImage query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectImage whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectImage whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectImage whereUpdatedAt($value)
 */
	class ProjectImage extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property int $project_id
 * @property int $user_id
 * @property string $title
 * @property string $content
 * @property string|null $file_path
 * @property string $type
 * @property \Illuminate\Support\Carbon $report_date
 * @property bool $is_public
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $file_extension
 * @property-read mixed $file_url
 * @property-read mixed $type_label
 * @property-read \App\Models\Project $project
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereContent($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereFilePath($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereIsPublic($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereProjectId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereReportDate($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereTitle($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReport whereUserId($value)
 */
	class ProjectReport extends \Eloquent {}
}

namespace App\Models{
/**
 * @property-read \App\Models\User|null $admin
 * @property-read \App\Models\Project|null $project
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReview newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReview newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|ProjectReview query()
 */
	class ProjectReview extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rating newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rating newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rating query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rating whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rating whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Rating whereUpdatedAt($value)
 */
	class Rating extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property string|null $phone
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string $password
 * @property string $user_type
 * @property string|null $institution_name
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $address
 * @property string|null $bio
 * @property string|null $avatar
 * @property bool $status
 * @property string|null $website
 * @property string|null $facebook
 * @property string|null $twitter
 * @property string|null $linkedin
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Comment> $comments
 * @property-read int|null $comments_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Donation> $donations
 * @property-read int|null $donations_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Feedback> $feedback
 * @property-read int|null $feedback_count
 * @property-read mixed $active_projects_count
 * @property-read mixed $avatar_url
 * @property-read mixed $average_rating
 * @property-read mixed $completed_projects_count
 * @property-read mixed $display_name
 * @property-read mixed $institution_type_name
 * @property-read mixed $profile_url
 * @property-read mixed $role_name
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project> $institutionProjects
 * @property-read int|null $institution_projects_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstitutionRating> $institutionRatings
 * @property-read int|null $institution_ratings_count
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Permission> $permissions
 * @property-read int|null $permissions_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Rating> $projectRatings
 * @property-read int|null $project_ratings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Project> $projects
 * @property-read int|null $projects_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\InstitutionRating> $receivedRatings
 * @property-read int|null $received_ratings_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\ProjectReport> $reports
 * @property-read int|null $reports_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \Spatie\Permission\Models\Role> $roles
 * @property-read int|null $roles_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\VolunteerRequest> $volunteerRequests
 * @property-read int|null $volunteer_requests_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User active()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User admins()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User citizens()
 * @method static \Database\Factories\UserFactory factory($count = null, $state = [])
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User institutions()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User permission($permissions, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User role($roles, $guard = null, $without = false)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User volunteers()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAddress($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereAvatar($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereBio($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFacebook($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereInstitutionName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereLinkedin($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePhone($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereStatus($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereTwitter($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUserType($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereWebsite($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withDonations()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withProjects()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withVolunteerRequests()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutPermission($permissions)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User withoutRole($roles, $guard = null)
 */
	class User extends \Eloquent {}
}

namespace App\Models{
/**
 * @property int $id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $duration
 * @property-read mixed $status_label
 * @property-read \App\Models\Project|null $project
 * @property-read \App\Models\User|null $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VolunteerRequest newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VolunteerRequest newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VolunteerRequest query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VolunteerRequest whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VolunteerRequest whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|VolunteerRequest whereUpdatedAt($value)
 */
	class VolunteerRequest extends \Eloquent {}
}

