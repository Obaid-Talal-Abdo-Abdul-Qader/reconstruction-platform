<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    use RegistersUsers;

    /**
     * المسار بعد التسجيل الناجح
     */
    protected $redirectTo = '/dashboard';

    /**
     * إنشاء نسخة جديدة من الكونترولر
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * عرض نموذج التسجيل
     */
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    /**
     * معالجة طلب التسجيل
     */
    public function register(Request $request)
    {
        $this->validator($request->all())->validate();

        event(new Registered($user = $this->create($request->all())));

        // تسجيل الدخول تلقائياً بعد التسجيل
        Auth::login($user);

        // إعادة التوجيه مع رسالة نجاح
        return redirect($this->redirectPath())
            ->with('success', 'تم إنشاء حسابك بنجاح! مرحباً بك في منصة إعادة الإعمار.');
    }

    /**
     * الحصول على validator للبيانات الواردة
     */
    protected function validator(array $data)
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'user_type' => ['required', 'string', 'in:citizen,volunteer,institution'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['required', 'accepted'],
        ];

        // حقل institution_name فقط للمؤسسات
        if (isset($data['user_type']) && $data['user_type'] === 'institution') {
            $rules['institution_name'] = ['required', 'string', 'max:255'];
        } else {
            $rules['institution_name'] = ['nullable', 'string', 'max:255'];
        }

        return Validator::make($data, $rules, [
            'terms.required' => 'يجب الموافقة على الشروط والأحكام',
            'institution_name.required' => 'اسم المؤسسة مطلوب عند اختيار نوع الحساب "مؤسسة"',
            'institution_name.string' => 'اسم المؤسسة يجب أن يكون نصاً',
            'password.confirmed' => 'كلمة المرور غير متطابقة',
            'password.min' => 'كلمة المرور يجب أن تحتوي على 8 أحرف على الأقل',
        ]);
    }

    /**
     * إنشاء مستخدم جديد بعد التحقق
     */
    protected function create(array $data)
    {
        // إعداد البيانات الأساسية
        $userData = [
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'user_type' => $data['user_type'],
            'password' => Hash::make($data['password']),
            'email_verified_at' => now(),
        ];

        // فقط أضف institution_name إذا كان نوع الحساب مؤسسة
        if ($data['user_type'] === 'institution' && isset($data['institution_name'])) {
            $userData['institution_name'] = $data['institution_name'];
        } else {
            $userData['institution_name'] = null; // أو يمكنك تركه null
        }

        // إنشاء المستخدم
        $user = User::create($userData);

        // تعيين الدور للمستخدم باستخدام Spatie Permission
        $user->assignRole($data['user_type']);

        // إضافة معلومات إضافية للمؤسسات
        if ($data['user_type'] === 'institution') {
            $user->update([
                'institution_type' => 'private',
                'institution_verified' => false,
            ]);
        }

        return $user;
    }

    /**
     * الحصول على المستخدم المسجل
     */
    protected function registered(Request $request, $user)
    {
        return redirect()->intended($this->redirectPath());
    }
}
