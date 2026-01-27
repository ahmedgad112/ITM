<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\OfficeData;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            return redirect()->route($user->getDashboardRoute());
        }
        return view('auth.login');
    }
    
    public function login(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'required|string',
        ]);
        
        // البحث عن المستخدم مع مراعاة حالة الأحرف (case-sensitive)
        $user = User::whereRaw('BINARY username = ?', [$request->username])->first();
        
        if (!$user) {
            return back()->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة'])->withInput();
        }
        
        if (!Hash::check($request->password, $user->password)) {
            return back()->withErrors(['username' => 'اسم المستخدم أو كلمة المرور غير صحيحة'])->withInput();
        }
        
        Auth::login($user);
        
        return redirect()->route($user->getDashboardRoute());
    }
    
    public function logout()
    {
        Auth::logout();
        return redirect()->route('login')->with('success', 'تم تسجيل الخروج بنجاح');
    }
    
    public function profile()
    {
        $user = Auth::user();
        
        // إحصائيات البيانات المدخلة
        $totalRecords = OfficeData::where('entered_by_username', $user->username)->count();
        $totalBuildings = OfficeData::where('entered_by_username', $user->username)
            ->distinct('building')
            ->count('building');
        $totalEmployees = OfficeData::where('entered_by_username', $user->username)
            ->distinct('employee_name')
            ->count('employee_name');
        $todayRecords = OfficeData::where('entered_by_username', $user->username)
            ->whereDate('created_at', today())
            ->count();
        $monthRecords = OfficeData::where('entered_by_username', $user->username)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();
        
        // جميع البيانات التي أدخلها المستخدم
        $userRecords = OfficeData::where('entered_by_username', $user->username)
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('profile.index', compact('user', 'totalRecords', 'totalBuildings', 'totalEmployees', 'todayRecords', 'monthRecords', 'userRecords'));
    }
    
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'current_password.required' => 'كلمة المرور الحالية مطلوبة',
            'password.required' => 'كلمة المرور الجديدة مطلوبة',
            'password.min' => 'كلمة المرور يجب أن تكون على الأقل 6 أحرف',
            'password.confirmed' => 'تأكيد كلمة المرور غير متطابق',
        ]);
        
        /** @var User $user */
        $user = Auth::user();
        
        // التحقق من كلمة المرور الحالية
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'كلمة المرور الحالية غير صحيحة'])->withInput();
        }
        
        // تحديث كلمة المرور
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        
        return back()->with('success', 'تم تغيير كلمة المرور بنجاح');
    }
}
