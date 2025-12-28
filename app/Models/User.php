<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\Auth; // أضف هذا السطر

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable;

    /**
     * الحقول القابلة للتعبئة
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'user_type',
        'institution_name',
        'institution_type',
        'address',
        'bio',
        'avatar',
        'status',
        'website',
        'facebook',
        'twitter',
        'linkedin',
        'email_verified_at',
        'last_login_at',
        'login_count',
    ];

    /**
     * الحقول المخفية
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * التحويلات
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'last_login_at' => 'datetime',
        'login_count' => 'integer',
        'status' => 'boolean',
    ];

    /**
     * الإضافات المحسوبة (Accessors)
     */
    protected $appends = [
        'avatar_url',
        'display_name',
        'role_name',
    ];

    // ==================== العلاقات ====================

    /**
     * المشاريع التي أنشأها المستخدم (للمؤسسات)
     */
    public function projects()
    {
        return $this->hasMany(Project::class, 'institution_id');
    }

    /**
     * المشاريع كمؤسسة (مرادف للمشاريع)
     */
    public function institutionProjects()
    {
        return $this->hasMany(Project::class, 'institution_id');
    }

    /**
     * التبرعات التي قدمها المستخدم
     */
    public function donations()
    {
        return $this->hasMany(Donation::class);
    }

    /**
     * طلبات التطوع التي قدمها المستخدم
     */
    public function volunteerRequests()
    {
        return $this->hasMany(VolunteerRequest::class);
    }

    /**
     * التعليقات التي كتبها المستخدم
     */
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    /**
     * التقييمات التي أعطاها المستخدم للمشاريع
     */
    public function projectRatings()
    {
        return $this->hasMany(Rating::class, 'user_id');
    }

    /**
     * التقييمات التي أعطاها المستخدم للمؤسسات
     */
    public function institutionRatings()
    {
        // إذا كان لديك نموذج InstitutionRating
        if (class_exists('App\Models\InstitutionRating')) {
            return $this->hasMany(InstitutionRating::class, 'rater_id');
        }

        // بديل: استخدام التقييمات العادية
        return $this->hasMany(Rating::class, 'user_id');
    }

    /**
     * التقييمات التي تلقاها المستخدم (للمؤسسات)
     */
    public function receivedRatings()
    {
        // إذا كان لديك نموذج InstitutionRating
        if (class_exists('App\Models\InstitutionRating')) {
            return $this->hasMany(InstitutionRating::class, 'institution_id');
        }

        // بديل: لا توجد تقييمات للمؤسسات في النموذج الحالي
        return $this->hasMany(Rating::class, 'project_id');
    }

    /**
     * التقارير التي أنشأها المستخدم
     */
    public function reports()
    {
        // إذا كان لديك نموذج ProjectReport
        if (class_exists('App\Models\ProjectReport')) {
            return $this->hasMany(ProjectReport::class);
        }

        // بديل: لا توجد تقارير في النموذج الحالي
        return $this->hasMany('App\Models\Project', 'institution_id');
    }

    /**
     * إشعارات Laravel الخاصة بالمستخدم
     */
    public function notifications()
    {
        return $this->hasMany('Illuminate\Notifications\DatabaseNotification');
    }

    /**
     * الشكاوى والاقتراحات التي أرسلها المستخدم
     */
    public function feedback()
    {
        // إذا كان لديك نموذج Feedback
        if (class_exists('App\Models\Feedback')) {
            return $this->hasMany(Feedback::class);
        }

        // بديل: لا توجد شكاوى في النموذج الحالي
        return $this->hasMany(Comment::class)->where('type', 'feedback');
    }

    // ==================== الـ Accessors ====================

    /**
     * الحصول على رابط الصورة الشخصية
     */
    public function getAvatarUrlAttribute()
    {
        if ($this->avatar && file_exists(public_path($this->avatar))) {
            return asset($this->avatar);
        }

        // الصور الافتراضية حسب نوع المستخدم
        $default = match ($this->user_type) {
            'institution' => 'img/defaults/institution-avatar.png',
            'admin' => 'img/defaults/admin-avatar.png',
            'volunteer' => 'img/defaults/volunteer-avatar.png',
            default => 'img/defaults/user-avatar.png'
        };

        // إذا لم تكن الصورة موجودة، استخدم صورة افتراضية من Gravatar أو رابط فارغ
        if (!file_exists(public_path($default))) {
            // استخدام Gravatar أو صورة افتراضية عبر الإنترنت
            $hash = md5(strtolower(trim($this->email)));
            return "https://www.gravatar.com/avatar/{$hash}?d=identicon&s=200";
        }

        return asset($default);
    }

    /**
     * الحصول على اسم العرض
     */
    public function getDisplayNameAttribute()
    {
        if ($this->user_type == 'institution' && $this->institution_name) {
            return $this->institution_name;
        }

        return $this->name;
    }

    /**
     * الحصول على اسم الدور بشكل نصي
     */
    public function getRoleNameAttribute()
    {
        return match ($this->user_type) {
            'admin' => 'المشرف',
            'institution' => 'مؤسسة',
            'volunteer' => 'متطوع',
            'citizen' => 'مواطن',
            default => 'مستخدم'
        };
    }

    /**
     * الحصول على نوع المؤسسة بشكل نصي
     */
    public function getInstitutionTypeNameAttribute()
    {
        if ($this->user_type != 'institution') {
            return null;
        }

        return match ($this->institution_type) {
            'government' => 'حكومية',
            'private' => 'خاصة',
            'ngo' => 'منظمة غير ربحية',
            'charity' => 'جمعية خيرية',
            default => 'غير محدد'
        };
    }

    /**
     * الحصول على متوسط تقييم المؤسسة
     */
    public function getAverageRatingAttribute()
    {
        if ($this->user_type != 'institution') {
            return null;
        }

        // إذا كان لديك نظام تقييم للمؤسسات
        if (class_exists('App\Models\InstitutionRating')) {
            return $this->receivedRatings()->avg('rating');
        }

        // بديل: استخدام متوسط تقييم مشاريع المؤسسة
        return $this->projects()->withAvg('ratings', 'rating')->avg('ratings_avg_rating');
    }

    /**
     * الحصول على عدد المشاريع النشطة
     */
    public function getActiveProjectsCountAttribute()
    {
        return $this->projects()->where('status', 'active')->count();
    }

    /**
     * الحصول على عدد المشاريع المكتملة
     */
    public function getCompletedProjectsCountAttribute()
    {
        return $this->projects()->where('status', 'completed')->count();
    }

    /**
     * الحصول على رابط الملف الشخصي
     */
    public function getProfileUrlAttribute()
    {
        return route('institutions.show', $this->id);
    }

    // ==================== الـ Mutators ====================

    /**
     * تعيين كلمة المرور مع التهشير التلقائي
     */
    public function setPasswordAttribute($value)
    {
        // في Laravel 10+، استخدم Hash facade
        $this->attributes['password'] = \Illuminate\Support\Facades\Hash::make($value);
    }
    /**
     * تعيين البريد الإلكتروني مع تحويله لحروف صغيرة
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower($value);
    }

    /**
     * تعيين رقم الهاتف مع تنظيفه
     */
    public function setPhoneAttribute($value)
    {
        // إزالة جميع الأحرف غير الرقمية
        $cleaned = preg_replace('/[^0-9]/', '', $value);
        $this->attributes['phone'] = $cleaned;
    }

    /**
     * تعيين اسم المؤسسة (للمؤسسات فقط)
     */
    public function setInstitutionNameAttribute($value)
    {
        if ($this->user_type == 'institution') {
            $this->attributes['institution_name'] = $value;
        } else {
            $this->attributes['institution_name'] = null;
        }
    }

    // ==================== النطاقات (Scopes) ====================

    /**
     * نطاق للمشرفين
     */
    public function scopeAdmins($query)
    {
        return $query->where('user_type', 'admin');
    }

    /**
     * نطاق للمؤسسات
     */
    public function scopeInstitutions($query)
    {
        return $query->where('user_type', 'institution');
    }

    /**
     * نطاق للمتطوعين
     */
    public function scopeVolunteers($query)
    {
        return $query->where('user_type', 'volunteer');
    }

    /**
     * نطاق للمواطنين
     */
    public function scopeCitizens($query)
    {
        return $query->where('user_type', 'citizen');
    }

    /**
     * نطاق للمستخدمين النشطين
     */
    public function scopeActive($query)
    {
        return $query->where('status', true);
    }

    /**
     * نطاق للمستخدمين الذين لديهم مشاريع
     */
    public function scopeWithProjects($query)
    {
        return $query->has('projects');
    }

    /**
     * نطاق للمستخدمين الذين قاموا بالتبرع
     */
    public function scopeWithDonations($query)
    {
        return $query->has('donations');
    }

    /**
     * نطاق للمستخدمين الذين قاموا بالتطوع
     */
    public function scopeWithVolunteerRequests($query)
    {
        return $query->has('volunteerRequests');
    }

    // ==================== التوابع المساعدة ====================

    /**
     * التحقق مما إذا كان المستخدم مشرفاً
     */
    public function isAdmin(): bool
    {
        return $this->user_type === 'admin' || $this->hasRole('admin');
    }

    /**
     * التحقق مما إذا كان المستخدم مؤسسة
     */
    public function isInstitution(): bool
    {
        return $this->user_type === 'institution' || $this->hasRole('institution');
    }

    /**
     * التحقق مما إذا كان المستخدم متطوعاً
     */
    public function isVolunteer(): bool
    {
        return $this->user_type === 'volunteer' || $this->hasRole('volunteer');
    }

    /**
     * التحقق مما إذا كان المستخدم مواطناً
     */
    public function isCitizen(): bool
    {
        return $this->user_type === 'citizen' || $this->hasRole('citizen') ||
            (!$this->isAdmin() && !$this->isInstitution() && !$this->isVolunteer());
    }

    /**
     * التحقق مما إذا كان المستخدم يمكنه إضافة مشاريع
     */
    public function canCreateProjects(): bool
    {
        return $this->isInstitution() || $this->isAdmin();
    }

    /**
     * التحقق مما إذا كان المستخدم يمكنه التبرع
     */
    public function canDonate(): bool
    {
        return in_array($this->user_type, ['citizen', 'volunteer', 'institution', 'admin']);
    }

    /**
     * التحقق مما إذا كان المستخدم يمكنه التطوع
     */
    public function canVolunteer(): bool
    {
        return $this->isCitizen() || $this->isVolunteer();
    }

    /**
     * التحقق مما إذا كان المستخدم يمكنه التعليق
     */
    public function canComment(): bool
    {
        // لا تستخدم Auth في Model، بدلاً من ذلك
        return $this->exists; // أو تحقق بطرق أخرى
    }

// أو أزل هذه الدالة واستخدم middleware في الـ Controller

    /**
     * تسجيل وقت آخر دخول
     */
    public function recordLogin()
    {
        $this->update([
            'last_login_at' => now(),
            'login_count' => ($this->login_count ?? 0) + 1,
        ]);
    }

    /**
     * الحصول على إحصائيات المستخدم
     */
    public function getStats(): array
    {
        return [
            'projects_count' => $this->projects()->count(),
            'active_projects_count' => $this->active_projects_count,
            'completed_projects_count' => $this->completed_projects_count,
            'donations_count' => $this->donations()->count(),
            'donations_total' => $this->donations()->sum('amount'),
            'volunteer_requests_count' => $this->volunteerRequests()->count(),
            'comments_count' => $this->comments()->count(),
            'average_rating' => $this->average_rating,
        ];
    }

    /**
     * تنسيق بيانات المستخدم للعرض
     */
    public function formatForApi(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'user_type' => $this->user_type,
            'role_name' => $this->role_name,
            'institution_name' => $this->institution_name,
            'institution_type' => $this->institution_type,
            'institution_type_name' => $this->institution_type_name,
            'avatar_url' => $this->avatar_url,
            'display_name' => $this->display_name,
            'bio' => $this->bio,
            'website' => $this->website,
            'address' => $this->address,
            'status' => $this->status,
            'created_at' => $this->created_at ? $this->created_at->format('Y-m-d H:i:s') : null,
            'stats' => $this->getStats(),
        ];
    }

    /**
     * تنسيق بسيط للمستخدم
     */
    public function formatSimple(): array
    {
        return [
            'id' => $this->id,
            'name' => $this->display_name,
            'avatar' => $this->avatar_url,
            'type' => $this->user_type,
            'role_name' => $this->role_name,
        ];
    }

    /**
     * التحقق مما إذا كان المستخدم جديداً
     */
    public function isNewUser(): bool
    {
        if (!$this->created_at) {
            return false;
        }
        return $this->created_at->gt(now()->subDays(7));
    }

    /**
     * التحقق مما إذا كان المستخدم نشطاً مؤخراً
     */
    public function isRecentlyActive(): bool
    {
        if (!$this->last_login_at) {
            return false;
        }

        return $this->last_login_at->gt(now()->subDays(30));
    }

    /**
     * تعيين الدور التلقائي بناءً على user_type
     */
    protected static function boot()
    {
        parent::boot();

        static::created(function ($user) {
            // تعيين الدور للمستخدم الجديد
            if (!empty($user->user_type)) {
                try {
                    $user->assignRole($user->user_type);
                } catch (\Exception $e) {
                    // تجاهل الخطأ إذا لم يكن الدور موجوداً بعد
                    \Log::warning('Cannot assign role to user: ' . $e->getMessage());
                }
            }
        });

        static::updated(function ($user) {
            // تحديث الدور إذا تغير user_type
            if ($user->isDirty('user_type')) {
                try {
                    $user->syncRoles([$user->user_type]);
                } catch (\Exception $e) {
                    \Log::warning('Cannot sync roles for user: ' . $e->getMessage());
                }
            }
        });
    }
}
