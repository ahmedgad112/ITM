<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserManagementController extends Controller
{
    public function index()
    {
        $users = User::with('creator')->orderBy('name')->get();
        return view('users.index', compact('users'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,manager,support',
        ]);
        
        User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'created_by' => Auth::id(),
        ]);
        
        return back()->with('success', 'تم إضافة المستخدم بنجاح');
    }
    
    public function updateRole(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return back()->with('error', 'لا يمكن تغيير صلاحية حسابك الخاص');
        }
        
        $adminCount = User::where('role', 'admin')->count();
        if ($user->role === 'admin' && $adminCount <= 1) {
            return back()->with('error', 'لا يمكن حذف المدير الوحيد');
        }
        
        $request->validate([
            'role' => 'required|in:admin,manager,support',
        ]);
        
        $user->update(['role' => $request->role]);
        
        return back()->with('success', 'تم تحديث الصلاحية بنجاح');
    }
    
    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users.edit', compact('user'));
    }
    
    public function update(Request $request, $id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username,' . $id,
            'role' => 'required|in:admin,manager,support',
        ]);
        
        if ($user->id === Auth::id() && $request->role !== $user->role) {
            return back()->with('error', 'لا يمكن تغيير صلاحية حسابك الخاص');
        }
        
        $adminCount = User::where('role', 'admin')->count();
        if ($user->role === 'admin' && $request->role !== 'admin' && $adminCount <= 1) {
            return back()->with('error', 'لا يمكن تغيير صلاحية المدير الوحيد');
        }
        
        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'role' => $request->role,
        ]);
        
        return redirect()->route('users.index')->with('success', 'تم تحديث بيانات المستخدم بنجاح');
    }
    
    public function resetPassword(Request $request, $id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);
        
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
        ]);
        
        $user->update([
            'password' => Hash::make($request->password),
        ]);
        
        return back()->with('success', 'تم إعادة تعيين كلمة المرور بنجاح');
    }
    
    public function destroy($id)
    {
        /** @var User $user */
        $user = User::findOrFail($id);
        
        if ($user->id === Auth::id()) {
            return back()->with('error', 'لا يمكن حذف حسابك الخاص');
        }
        
        $adminCount = User::where('role', 'admin')->count();
        if ($user->role === 'admin' && $adminCount <= 1) {
            return back()->with('error', 'لا يمكن حذف المدير الوحيد');
        }
        
        $user->delete();
        
        return back()->with('success', 'تم حذف المستخدم بنجاح');
    }
}
