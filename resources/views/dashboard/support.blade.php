@extends('layouts.app')

@section('title', 'لوحة تحكم الدعم')

@section('content')
<div class="row mb-4 g-3">
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
            <div class="card-body position-relative">
                <div class="stat-icon"><i class="bi bi-database"></i></div>
                <h6 class="mb-2 opacity-75">إجمالي السجلات</h6>
                <h2 class="mb-0">{{ number_format($totalRecords) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%);">
            <div class="card-body position-relative">
                <div class="stat-icon"><i class="bi bi-building"></i></div>
                <h6 class="mb-2 opacity-75">عدد المباني</h6>
                <h2 class="mb-0">{{ number_format($totalBuildings) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);">
            <div class="card-body position-relative">
                <div class="stat-icon"><i class="bi bi-people"></i></div>
                <h6 class="mb-2 opacity-75">عدد الموظفين</h6>
                <h2 class="mb-0">{{ number_format($totalEmployees) }}</h2>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-md-6 col-lg-3">
        <div class="card stat-card text-white" style="background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);">
            <div class="card-body position-relative">
                <div class="stat-icon"><i class="bi bi-calendar-day"></i></div>
                <h6 class="mb-2 opacity-75">سجلات اليوم</h6>
                <h2 class="mb-0">{{ number_format($todayRecords) }}</h2>
            </div>
        </div>
    </div>
</div>

<div class="card modern-card mb-4 border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-lightning-charge text-success"></i> الأوامر السريعة</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-12 col-md-6">
                <a href="{{ route('data.collect') }}" class="btn btn-primary quick-action-btn w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 140px; border-radius: 12px;">
                    <i class="bi bi-plus-circle" style="font-size: 3rem;"></i>
                    <span class="mt-3 fs-5 fw-bold">إضافة بيانات</span>
                </a>
            </div>
            <div class="col-12 col-md-6">
                <a href="{{ route('profile') }}" class="btn btn-info quick-action-btn w-100 h-100 d-flex flex-column align-items-center justify-content-center" style="min-height: 140px; border-radius: 12px;">
                    <i class="bi bi-person-circle" style="font-size: 3rem;"></i>
                    <span class="mt-3 fs-5 fw-bold">الملف الشخصي</span>
                </a>
            </div>
        </div>
    </div>
</div>

<div class="card modern-card mb-4 border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-funnel text-primary"></i> فلترة البيانات</h5>
    </div>
    <div class="card-body form-modern">
        <form method="GET" action="{{ route('dashboard.support') }}">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">اسم المبني</label>
                    <select name="building" class="form-select">
                        <option value="">الكل</option>
                        @foreach($buildings as $building)
                        <option value="{{ $building->name }}" {{ request('building') == $building->name ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">اسم الموظف</label>
                    <input type="text" name="employee_name" class="form-control" value="{{ request('employee_name') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">نوع الجهاز</label>
                    <select name="device_type" class="form-select">
                        <option value="">الكل</option>
                        @foreach($deviceTypes as $type)
                        <option value="{{ $type->name }}" {{ request('device_type') == $type->name ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary mt-4"><i class="bi bi-search"></i> بحث</button>
                    <a href="{{ route('dashboard.support') }}" class="btn btn-secondary mt-4"><i class="bi bi-x-circle"></i> إعادة تعيين</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card modern-card border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-list-ul text-primary"></i> آخر 10 سجلات</h5>
        <div>
            <button type="button" class="btn btn-sm btn-outline-primary" id="refresh-dashboard-btn" onclick="refreshDashboardCards()" title="تحديث البيانات">
                <i class="bi bi-arrow-clockwise" id="refresh-dashboard-icon"></i> تحديث
            </button>
            <a href="{{ route('data.collect') }}" class="btn btn-sm btn-primary">
                <i class="bi bi-plus-circle"></i> إضافة بيانات
            </a>
        </div>
    </div>
    <div class="card-body">
        <div class="row g-3" id="dashboard-last-records">
            @forelse($lastRecords as $record)
            <div class="col-12 col-md-6">
                <div class="card data-card h-100 border">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h6 class="card-title mb-0">
                                <i class="bi bi-person-circle text-primary"></i> {{ $record->employee_name }}
                            </h6>
                            @if($record->device_type)
                            <span class="badge bg-info">{{ $record->device_type }}</span>
                            @endif
                        </div>
                        <div class="mb-2">
                            <i class="bi bi-building text-muted"></i> <strong>المبني:</strong> {{ $record->building }}
                            @if($record->floor) - <strong>الدور:</strong> {{ $record->floor }} @endif
                            @if($record->office) - <strong>المكتب:</strong> {{ $record->office }} @endif
                        </div>
                        <div class="mb-2">
                            <i class="bi bi-hdd text-muted"></i> <strong>رقم الجهاز:</strong> {{ $record->employee_id ?? '-' }}
                        </div>
                        @if($record->active_ports_list)
                        <div class="mb-2">
                            <i class="bi bi-check-circle text-success"></i> <strong>البورتات النشطة:</strong> 
                            <span class="badge bg-success">{{ $record->active_ports_list }}</span>
                        </div>
                        @endif
                        <div class="mt-3 pt-3 border-top">
                            <small class="text-muted">
                                <i class="bi bi-person-check"></i> {{ $record->entered_by }} - 
                                <i class="bi bi-calendar"></i> {{ $record->created_at->format('Y-m-d H:i') }}
                            </small>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <div class="alert alert-info text-center py-5">
                    <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                    <p class="mt-3 mb-0">لا توجد بيانات</p>
                </div>
            </div>
            @endforelse
        </div>
    </div>
</div>

@push('styles')
<style>
@keyframes card-fade-in {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
.dashboard-card-fade-in {
    animation: card-fade-in 0.4s ease-out forwards;
}
#refresh-dashboard-icon.spinning {
    animation: spin 0.6s linear infinite;
}
@keyframes spin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
}
</style>
@endpush

@push('scripts')
<script>
function esc(v) {
    if (v == null || v === '') return '';
    const d = document.createElement('div');
    d.textContent = String(v);
    return d.innerHTML;
}

function buildCard(r) {
    const floor = r.floor != null ? ` - <strong>الدور:</strong> ${esc(r.floor)}` : '';
    const office = r.office ? ` - <strong>المكتب:</strong> ${esc(r.office)}` : '';
    const deviceType = r.device_type ? `<span class="badge bg-info">${esc(r.device_type)}</span>` : '';
    const activePorts = r.active_ports_list ? `
        <div class="mb-2">
            <i class="bi bi-check-circle text-success"></i> <strong>البورتات النشطة:</strong> 
            <span class="badge bg-success">${esc(r.active_ports_list)}</span>
        </div>` : '';

    return `<div class="col-12 col-md-6 dashboard-card-fade-in">
        <div class="card data-card h-100 border">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="card-title mb-0">
                        <i class="bi bi-person-circle text-primary"></i> ${esc(r.employee_name)}
                    </h6>
                    ${deviceType}
                </div>
                <div class="mb-2">
                    <i class="bi bi-building text-muted"></i> <strong>المبني:</strong> ${esc(r.building)}${floor}${office}
                </div>
                <div class="mb-2">
                    <i class="bi bi-hdd text-muted"></i> <strong>رقم الجهاز:</strong> ${r.employee_id ? esc(r.employee_id) : '-'}
                </div>
                ${activePorts}
                <div class="mt-3 pt-3 border-top">
                    <small class="text-muted">
                        <i class="bi bi-person-check"></i> ${esc(r.entered_by)} - 
                        <i class="bi bi-calendar"></i> ${esc(r.created_at || '')}
                    </small>
                </div>
            </div>
        </div>
    </div>`;
}

function renderEmpty() {
    return `<div class="col-12 dashboard-card-fade-in">
        <div class="alert alert-info text-center py-5">
            <i class="bi bi-inbox" style="font-size: 3rem;"></i>
            <p class="mt-3 mb-0">لا توجد بيانات</p>
        </div>
    </div>`;
}

function refreshDashboardCards() {
    const container = document.getElementById('dashboard-last-records');
    const refreshBtn = document.getElementById('refresh-dashboard-btn');
    const refreshIcon = document.getElementById('refresh-dashboard-icon');
    
    if (!container) return;
    
    if (refreshIcon) refreshIcon.classList.add('spinning');
    if (refreshBtn) refreshBtn.disabled = true;
    
    fetch('{{ route("fetch.table.data") }}', { headers: { 'Accept': 'application/json' } })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            const data = json.data || [];
            if (data.length === 0) {
                container.innerHTML = renderEmpty();
            } else {
                container.innerHTML = data.map(buildCard).join('');
            }
        })
        .catch(function() {
            console.error('فشل تحديث البيانات');
        })
        .finally(function() {
            if (refreshIcon) refreshIcon.classList.remove('spinning');
            if (refreshBtn) refreshBtn.disabled = false;
        });
}
</script>
@endpush
@endsection
