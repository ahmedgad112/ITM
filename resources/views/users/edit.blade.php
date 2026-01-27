@extends('layouts.app')

@section('title', 'تعديل مستخدم')

@section('content')
<div class="card modern-card border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-pencil text-warning"></i> تعديل مستخدم</h5>
    </div>
    <div class="card-body form-modern">
        <form method="POST" action="{{ route('users.update', $user->id) }}">
            @csrf
            @method('PUT')
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">الاسم الكامل <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">اسم المستخدم <span class="text-danger">*</span></label>
                    <input type="text" name="username" class="form-control" value="{{ old('username', $user->username) }}" required>
                </div>
            </div>
            
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label">الصلاحية <span class="text-danger">*</span></label>
                    <select name="role" class="form-select" required {{ $user->id === auth()->id() ? 'disabled' : '' }}>
                        <option value="support" {{ old('role', $user->role) === 'support' ? 'selected' : '' }}>دعم</option>
                        <option value="manager" {{ old('role', $user->role) === 'manager' ? 'selected' : '' }}>مدير</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>مدير النظام</option>
                    </select>
                    @if($user->id === auth()->id())
                    <small class="text-muted">لا يمكن تغيير صلاحية حسابك الخاص</small>
                    @endif
                </div>
            </div>
            
            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check"></i> حفظ التغييرات
                </button>
                <a href="{{ route('users.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-right"></i> إلغاء
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
