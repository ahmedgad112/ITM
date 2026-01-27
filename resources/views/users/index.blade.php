@extends('layouts.app')

@section('title', 'إدارة المستخدمين')

@section('content')
<div class="card modern-card mb-4 border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-person-plus text-primary"></i> إضافة مستخدم جديد</h5>
    </div>
    <div class="card-body form-modern">
        <form method="POST" action="{{ route('users.store') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-3">
                    <input type="text" name="name" class="form-control" placeholder="الاسم الكامل" required>
                </div>
                <div class="col-md-3">
                    <input type="text" name="username" class="form-control" placeholder="اسم المستخدم" required>
                </div>
                <div class="col-md-2">
                    <input type="password" name="password" class="form-control" placeholder="كلمة المرور" required>
                </div>
                <div class="col-md-2">
                    <input type="password" name="password_confirmation" class="form-control" placeholder="تأكيد كلمة المرور" required>
                </div>
                <div class="col-md-2">
                    <select name="role" class="form-select" required>
                        <option value="support">دعم</option>
                        <option value="manager">مدير</option>
                        <option value="admin">مدير النظام</option>
                    </select>
                </div>
            </div>
            <div class="mt-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-person-plus"></i> إضافة مستخدم
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card modern-card border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-people text-primary"></i> قائمة المستخدمين</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-modern table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>الاسم</th>
                        <th>اسم المستخدم</th>
                        <th>الصلاحية</th>
                        <th>أنشأ بواسطة</th>
                        <th>تاريخ التسجيل</th>
                        <th>إجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                    <tr class="align-middle">
                        <td><span class="badge bg-secondary">{{ $user->id }}</span></td>
                        <td>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                <strong>{{ $user->name }}</strong>
                            </div>
                        </td>
                        <td>
                            <code class="text-dark">{{ $user->username }}</code>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('users.update-role', $user->id) }}" class="d-inline">
                                @csrf
                                @method('PUT')
                                <select name="role" class="form-select form-select-sm" onchange="this.form.submit()" 
                                        {{ $user->id === auth()->id() ? 'disabled' : '' }}
                                        style="min-width: 120px;">
                                    <option value="support" {{ $user->role === 'support' ? 'selected' : '' }}>دعم</option>
                                    <option value="manager" {{ $user->role === 'manager' ? 'selected' : '' }}>مدير</option>
                                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>مدير النظام</option>
                                </select>
                            </form>
                        </td>
                        <td>
                            @if($user->creator)
                                <div class="d-flex align-items-center">
                                    <i class="bi bi-person-check text-success me-2"></i>
                                    <span>{{ $user->creator->name }}</span>
                                </div>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td><small>{{ $user->created_at->format('Y-m-d') }}</small></td>
                        <td class="text-center">
                            <div class="btn-group btn-group-sm" role="group">
                                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-outline-warning" title="تعديل">
                                    <i class="bi bi-pencil"></i> تعديل
                                </a>
                                <button type="button" class="btn btn-outline-info" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#resetPasswordModal{{ $user->id }}"
                                        title="إعادة تعيين كلمة المرور">
                                    <i class="bi bi-key"></i> إعادة تعيين
                                </button>
                                @if($user->id !== auth()->id())
                                <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="حذف">
                                        <i class="bi bi-trash"></i> حذف
                                    </button>
                                </form>
                                @endif
                            </div>
                            
                            <!-- Modal لإعادة تعيين كلمة المرور -->
                            <div class="modal fade" id="resetPasswordModal{{ $user->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">
                                                <i class="bi bi-key text-info"></i> إعادة تعيين كلمة المرور
                                            </h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form method="POST" action="{{ route('users.reset-password', $user->id) }}">
                                            @csrf
                                            <div class="modal-body">
                                                <p class="mb-3">إعادة تعيين كلمة المرور للمستخدم: <strong>{{ $user->name }}</strong></p>
                                                <div class="mb-3">
                                                    <label class="form-label">كلمة المرور الجديدة</label>
                                                    <input type="password" name="password" class="form-control" required minlength="6">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label">تأكيد كلمة المرور</label>
                                                    <input type="password" name="password_confirmation" class="form-control" required minlength="6">
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="bi bi-check"></i> حفظ
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
