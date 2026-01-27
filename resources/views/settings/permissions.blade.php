@extends('layouts.app')

@section('title', 'إدارة الصلاحيات')

@section('content')
<div class="card modern-card mb-4 border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-shield-check text-primary"></i> إدارة صلاحيات الأدوار</h5>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('settings.permissions.update') }}">
            @csrf
            
            @php
                $roles = [
                    'admin' => ['name' => 'مدير النظام', 'color' => 'danger'],
                    'manager' => ['name' => 'مدير', 'color' => 'warning'],
                    'support' => ['name' => 'دعم', 'color' => 'info']
                ];
                
                $permissionLabels = [
                    'dashboard' => ['name' => 'لوحة التحكم', 'icon' => 'speedometer2'],
                    'add_data' => ['name' => 'إضافة بيانات', 'icon' => 'plus-circle'],
                    'view_all_data' => ['name' => 'عرض جميع البيانات', 'icon' => 'table'],
                    'edit_data' => ['name' => 'تعديل البيانات', 'icon' => 'pencil'],
                    'delete_data' => ['name' => 'حذف البيانات', 'icon' => 'trash'],
                    'export_excel' => ['name' => 'تصدير Excel', 'icon' => 'download'],
                    'manage_users' => ['name' => 'إدارة المستخدمين', 'icon' => 'people'],
                    'manage_settings' => ['name' => 'إدارة الإعدادات', 'icon' => 'gear'],
                    'view_profile' => ['name' => 'عرض الملف الشخصي', 'icon' => 'person-circle']
                ];
            @endphp
            
            <div class="row">
                @foreach($roles as $roleKey => $roleInfo)
                <div class="col-12 col-lg-4 mb-4">
                    <div class="card border-2 border-{{ $roleInfo['color'] }}">
                        <div class="card-header bg-{{ $roleInfo['color'] }} text-white">
                            <h6 class="mb-0">
                                <i class="bi bi-shield-fill"></i> {{ $roleInfo['name'] }}
                            </h6>
                        </div>
                        <div class="card-body">
                            @foreach($permissionLabels as $permKey => $permInfo)
                            <div class="form-check form-switch mb-3 p-2 border rounded">
                                <input class="form-check-input" type="checkbox" 
                                       name="permissions[{{ $roleKey }}][{{ $permKey }}]"
                                       id="perm_{{ $roleKey }}_{{ $permKey }}"
                                       value="1"
                                       {{ isset($permissions[$roleKey][$permKey]) && $permissions[$roleKey][$permKey] ? 'checked' : '' }}
                                       {{ ($roleKey === 'admin' && in_array($permKey, ['dashboard', 'view_profile'])) ? 'checked disabled' : '' }}>
                                <label class="form-check-label d-flex align-items-center" for="perm_{{ $roleKey }}_{{ $permKey }}">
                                    <i class="bi bi-{{ $permInfo['icon'] }} me-2 text-primary"></i>
                                    <span>{{ $permInfo['name'] }}</span>
                                </label>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            
            <div class="mt-4 text-center">
                <button type="submit" class="btn btn-primary btn-lg">
                    <i class="bi bi-save"></i> حفظ الصلاحيات
                </button>
                <a href="{{ route('settings.index') }}" class="btn btn-secondary btn-lg">
                    <i class="bi bi-arrow-right"></i> العودة للإعدادات
                </a>
            </div>
        </form>
    </div>
</div>

@push('styles')
<style>
    .form-check-input:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .card.border-2 {
        transition: transform 0.2s, box-shadow 0.2s;
    }
    .card.border-2:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }
    .form-check-label {
        cursor: pointer;
        user-select: none;
    }
</style>
@endpush

@endsection
