@extends('layouts.app')

@section('title', 'الملف الشخصي')

@push('styles')
<style>
.profile-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 20px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    overflow: hidden;
    position: relative;
    border: none;
}

.profile-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 140px;
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(10px);
}

.profile-avatar {
    width: 130px;
    height: 130px;
    background: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 25px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    position: relative;
    z-index: 1;
    transition: transform 0.3s ease;
}

.profile-avatar:hover {
    transform: scale(1.05);
}

.profile-avatar i {
    font-size: 4.5rem;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.stat-card {
    border-radius: 18px;
    border: none;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    height: 100%;
}

.stat-card:hover {
    transform: translateY(-8px);
    box-shadow: 0 12px 30px rgba(0,0,0,0.2);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    right: 0;
    width: 120px;
    height: 120px;
    background: rgba(255,255,255,0.15);
    border-radius: 50%;
    transform: translate(40px, -40px);
}

.stat-icon {
    font-size: 2.8rem;
    opacity: 0.95;
    margin-bottom: 12px;
    filter: drop-shadow(0 2px 4px rgba(0,0,0,0.2));
}

@media (max-width: 576px) {
    .stat-icon {
        font-size: 2rem;
        margin-bottom: 8px;
    }
    
    .stat-card .card-body h2 {
        font-size: 1.5rem !important;
    }
    
    .stat-card .card-body h6 {
        font-size: 0.75rem !important;
    }
}

.info-item {
    padding: 15px 0;
    border-bottom: 1px solid rgba(0,0,0,0.08);
    transition: background-color 0.2s ease;
}

.info-item:hover {
    background-color: rgba(102, 126, 234, 0.05);
    border-radius: 8px;
    padding-left: 10px;
    padding-right: 10px;
}

.info-item:last-child {
    border-bottom: none;
}

.info-item i {
    width: 35px;
    color: #667eea;
    font-size: 1.2rem;
}

.password-card {
    border-radius: 18px;
    border: none;
    box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    transition: box-shadow 0.3s ease;
}

.password-card:hover {
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

.password-card .card-header {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-bottom: 2px solid #667eea;
    border-radius: 18px 18px 0 0;
    padding: 1.25rem 1.5rem;
}

.password-card .form-control {
    border-radius: 10px;
    border: 1px solid #dee2e6;
    padding: 0.75rem 1rem;
    transition: all 0.3s ease;
    width: 100%;
}

.password-card .form-control:focus {
    border-color: #667eea;
    box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.15);
    transform: translateY(-2px);
}

.password-card .btn-primary {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border: none;
    border-radius: 10px;
    padding: 0.75rem 1.5rem;
    font-weight: 600;
    transition: all 0.3s ease;
    box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
}

.password-card .btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(102, 126, 234, 0.4);
}

/* Responsive Design */
@media (max-width: 992px) {
    .profile-card {
        margin-bottom: 2rem;
    }
    
    .profile-avatar {
        width: 110px;
        height: 110px;
        margin-bottom: 20px;
    }
    
    .profile-avatar i {
        font-size: 3.8rem;
    }
}

@media (max-width: 768px) {
    .profile-card {
        margin-bottom: 1.5rem;
    }
    
    .profile-avatar {
        width: 100px;
        height: 100px;
        margin-bottom: 15px;
    }
    
    .profile-avatar i {
        font-size: 3.5rem;
    }
    
    .stat-card {
        margin-bottom: 1rem;
    }
    
    .info-item {
        padding: 12px 0;
    }
    
    .info-item i {
        width: 30px;
        font-size: 1.1rem;
    }
    
    .password-card .card-body {
        padding: 1.5rem !important;
    }
}

@media (max-width: 576px) {
    .profile-card {
        border-radius: 15px;
    }
    
    .profile-avatar {
        width: 90px;
        height: 90px;
        margin-bottom: 12px;
    }
    
    .profile-avatar i {
        font-size: 3rem;
    }
    
    .profile-card .card-body {
        padding: 1.5rem 1rem !important;
    }
    
    .info-item {
        padding: 10px 0;
    }
    
    .password-card .card-header {
        padding: 1rem !important;
    }
    
    .password-card .card-body {
        padding: 1.25rem !important;
    }
    
    .password-card .row.g-3 > div {
        margin-bottom: 1rem;
    }
    
    .password-card .btn-lg {
        width: 100% !important;
    }
}
</style>
@endpush

@section('content')
<div class="row mb-4 g-3">
    <div class="col-12 col-md-4">
        <div class="card profile-card text-white mb-4">
            <div class="card-body text-center p-4" style="position: relative; z-index: 1;">
                <div class="profile-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>
                <h3 class="mb-2 fw-bold">{{ $user->name }}</h3>
                <div class="mb-3">
                    <span class="badge bg-light text-dark px-4 py-2 rounded-pill" style="font-size: 0.95rem; font-weight: 600;">
                        <i class="bi bi-shield-check-fill me-1"></i> 
                        @if($user->role === 'admin')
                            مدير النظام
                        @elseif($user->role === 'manager')
                            مدير
                        @else
                            مستخدم دعم
                        @endif
                    </span>
                </div>
            </div>
            <div class="card-body bg-white text-dark" style="position: relative; z-index: 1; padding: 1.5rem;">
                <div class="info-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-calendar3"></i>
                        <div class="ms-3 flex-grow-1">
                            <small class="text-muted d-block mb-1">تاريخ التسجيل</small>
                            <strong class="fs-6">{{ $user->created_at->format('Y-m-d') }}</strong>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-clock"></i>
                        <div class="ms-3 flex-grow-1">
                            <small class="text-muted d-block mb-1">وقت التسجيل</small>
                            <strong class="fs-6">{{ $user->created_at->format('H:i') }}</strong>
                        </div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-person-badge"></i>
                        <div class="ms-3 flex-grow-1">
                            <small class="text-muted d-block mb-1">اسم المستخدم</small>
                            <strong class="fs-6">{{ $user->username }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-md-8">
        <div class="row g-3 g-md-4">
            <div class="col-6 col-md-6 col-lg-4">
                <div class="card stat-card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                    <div class="card-body position-relative p-3 p-md-4">
                        <div class="stat-icon"><i class="bi bi-database-fill"></i></div>
                        <h6 class="mb-2 opacity-90 fw-normal" style="font-size: 0.85rem;">إجمالي السجلات</h6>
                        <h2 class="mb-0 fw-bold" style="font-size: 1.75rem;">{{ number_format($totalRecords) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-4">
                <div class="card stat-card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
                    <div class="card-body position-relative p-3 p-md-4">
                        <div class="stat-icon"><i class="bi bi-building-fill"></i></div>
                        <h6 class="mb-2 opacity-90 fw-normal" style="font-size: 0.85rem;">عدد المباني</h6>
                        <h2 class="mb-0 fw-bold" style="font-size: 1.75rem;">{{ number_format($totalBuildings) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-4">
                <div class="card stat-card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
                    <div class="card-body position-relative p-3 p-md-4">
                        <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
                        <h6 class="mb-2 opacity-90 fw-normal" style="font-size: 0.85rem;">عدد الموظفين</h6>
                        <h2 class="mb-0 fw-bold" style="font-size: 1.75rem;">{{ number_format($totalEmployees) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-4">
                <div class="card stat-card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
                    <div class="card-body position-relative p-3 p-md-4">
                        <div class="stat-icon"><i class="bi bi-calendar-day-fill"></i></div>
                        <h6 class="mb-2 opacity-90 fw-normal" style="font-size: 0.85rem;">سجلات اليوم</h6>
                        <h2 class="mb-0 fw-bold" style="font-size: 1.75rem;">{{ number_format($todayRecords) }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-6 col-lg-4">
                <div class="card stat-card text-white" style="background: linear-gradient(135deg, #30cfd0 0%, #330867 100%);">
                    <div class="card-body position-relative p-3 p-md-4">
                        <div class="stat-icon"><i class="bi bi-calendar-month-fill"></i></div>
                        <h6 class="mb-2 opacity-90 fw-normal" style="font-size: 0.85rem;">سجلات الشهر</h6>
                        <h2 class="mb-0 fw-bold" style="font-size: 1.75rem;">{{ number_format($monthRecords) }}</h2>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Change Password Card - Full Width -->
<div class="row mb-4">
    <div class="col-12">
        <div class="card password-card">
            <div class="card-header">
                <h5 class="mb-0 fw-bold">
                    <i class="bi bi-key-fill text-primary me-2"></i> تغيير كلمة المرور
                </h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('profile.password.update') }}" id="changePasswordForm">
                    @csrf
                    <div class="row g-3">
                        <div class="col-12 col-md-4">
                            <label for="current_password" class="form-label fw-bold mb-2">
                                <i class="bi bi-lock-fill text-primary me-2"></i> كلمة المرور الحالية
                            </label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" name="current_password" required
                                   placeholder="أدخل كلمة المرور الحالية">
                            @error('current_password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="password" class="form-label fw-bold mb-2">
                                <i class="bi bi-lock-fill text-primary me-2"></i> كلمة المرور الجديدة
                            </label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="password" name="password" required minlength="6"
                                   placeholder="أدخل كلمة المرور الجديدة (6 أحرف على الأقل)">
                            @error('password')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-12 col-md-4">
                            <label for="password_confirmation" class="form-label fw-bold mb-2">
                                <i class="bi bi-lock-fill text-primary me-2"></i> تأكيد كلمة المرور الجديدة
                            </label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation" required minlength="6"
                                   placeholder="أعد إدخال كلمة المرور الجديدة">
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-12">
                            <div class="d-grid d-md-block">
                                <button type="submit" class="btn btn-primary btn-lg w-100 w-md-auto">
                                    <i class="bi bi-check-circle-fill me-2"></i> تغيير كلمة المرور
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0 mt-4">
    <div class="card-header bg-white border-bottom" style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;">
        <div class="d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">
                <i class="bi bi-list-ul text-primary me-2"></i> جميع البيانات التي أدخلتها
            </h5>
            <span class="badge bg-primary rounded-pill px-3 py-2" style="font-size: 0.9rem;">
                {{ $userRecords->total() }} سجل
            </span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="border-0">#</th>
                        <th class="border-0">المبني</th>
                        <th class="border-0">الدور</th>
                        <th class="border-0">المكتب</th>
                        <th class="border-0">الموظف</th>
                        <th class="border-0">نوع الجهاز</th>
                        <th class="border-0">رقم الجهاز</th>
                        <th class="border-0">البورتات</th>
                        <th class="border-0">البورتات النشطة</th>
                        <th class="border-0">التاريخ</th>
                        @if(auth()->user()->isAdmin())
                        <th class="border-0 text-center">إجراءات</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @forelse($userRecords as $record)
                    <tr class="align-middle">
                        <td data-label="#"><span class="badge bg-secondary">{{ $record->id }}</span></td>
                        <td data-label="المبني"><strong>{{ $record->building }}</strong></td>
                        <td data-label="الدور">{{ $record->floor ?? '-' }}</td>
                        <td data-label="المكتب">{{ $record->office ?? '-' }}</td>
                        <td data-label="الموظف">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                {{ $record->employee_name }}
                            </div>
                        </td>
                        <td data-label="نوع الجهاز">
                            @if($record->device_type)
                            <span class="badge bg-info">{{ $record->device_type }}</span>
                            @else
                            -
                            @endif
                        </td>
                        <td data-label="رقم الجهاز">{{ $record->employee_id ?? '-' }}</td>
                        <td data-label="البورتات"><small class="text-muted">{{ $record->ports_list }}</small></td>
                        <td data-label="البورتات النشطة">
                            @if($record->active_ports_list)
                                <span class="badge bg-success">{{ $record->active_ports_list }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="التاريخ"><small>{{ $record->created_at->format('Y-m-d H:i') }}</small></td>
                        @if(auth()->user()->hasPermission('edit_data') || auth()->user()->hasPermission('delete_data'))
                        <td>
                            <div class="btn-group btn-group-sm">
                                @if(auth()->user()->hasPermission('edit_data'))
                                <a href="{{ route('data.edit', $record->id) }}" class="btn btn-outline-warning" title="تعديل">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('delete_data'))
                                <form action="{{ route('data.delete', $record->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="حذف">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="{{ (auth()->user()->hasPermission('edit_data') || auth()->user()->hasPermission('delete_data')) ? '10' : '9' }}" class="text-center py-5">
                            <div class="text-muted">
                                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                                <p class="mt-3">لا توجد بيانات</p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($userRecords->hasPages())
    <div class="card-footer bg-white border-top">
        {{ $userRecords->links() }}
    </div>
    @endif
</div>
@endsection
