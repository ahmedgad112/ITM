@extends('layouts.app')

@section('title', 'جدول البيانات')

@section('content')
<div class="card modern-card mb-4 border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-funnel text-primary"></i> فلترة البيانات</h5>
    </div>
    <div class="card-body form-modern">
        <form method="GET" action="{{ route('data.table') }}" id="filterForm">
            <div class="row g-3">
                <div class="col-md-3">
                    <label class="form-label small text-muted">المبني</label>
                    <select name="building" class="form-select">
                        <option value="">جميع المباني</option>
                        @foreach($buildings as $building)
                        <option value="{{ $building->name }}" {{ request('building') == $building->name ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">الدور</label>
                    <input type="number" name="floor" class="form-control" placeholder="الدور" value="{{ request('floor') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">رقم المكتب</label>
                    <input type="text" name="office" class="form-control" placeholder="رقم المكتب" value="{{ request('office') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">الإدارة</label>
                    <input type="text" name="department" class="form-control" placeholder="الإدارة" value="{{ request('department') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label small text-muted">اسم الموظف</label>
                    <input type="text" name="employee_name" class="form-control" placeholder="اسم الموظف" value="{{ request('employee_name') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label small text-muted">نوع الجهاز</label>
                    <select name="device_type" class="form-select">
                        <option value="">جميع الأنواع</option>
                        @foreach($deviceTypes as $type)
                        <option value="{{ $type->name }}" {{ request('device_type') == $type->name ? 'selected' : '' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-12">
                    <div class="btn-group flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> بحث</button>
                        <a href="{{ route('data.table') }}" class="btn btn-secondary"><i class="bi bi-x-circle"></i> إعادة تعيين</a>
                        @if(auth()->user()->hasPermission('export_excel'))
                        <a href="{{ route('export') }}?{{ http_build_query(request()->all()) }}" class="btn btn-success">
                            <i class="bi bi-download"></i> تصدير Excel
                        </a>
                        @endif
                        @if(auth()->user()->hasPermission('delete_data'))
                        <button type="button" class="btn btn-danger" onclick="clearAllData()">
                            <i class="bi bi-trash"></i> حذف الكل
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card modern-card border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-table text-primary"></i> جميع البيانات</h5>
        <div class="d-flex align-items-center gap-2">
            <button type="button" class="btn btn-sm btn-outline-primary" id="refresh-table-btn" onclick="refreshTable()" title="تحديث البيانات">
                <i class="bi bi-arrow-clockwise" id="refresh-icon"></i> تحديث
            </button>
            <span class="badge bg-primary rounded-pill">{{ $allRecords->total() }}</span>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive table-wrapper">
            <table class="table table-modern table-hover mb-0 table-striped" id="data-table" data-csrf="{{ csrf_token() }}">
                <thead class="table-light">
                    <tr>
                        <th style="width: 50px;" class="text-center">#</th>
                        <th style="min-width: 100px;">المبني</th>
                        <th style="width: 70px;" class="text-center">الدور</th>
                        <th style="min-width: 90px;">المكتب</th>
                        <th style="min-width: 120px;">الإدارة</th>
                        <th style="min-width: 130px;">الموظف</th>
                        <th style="min-width: 110px;">نوع الجهاز</th>
                        <th style="min-width: 100px;">رقم الجهاز</th>
                        <th style="min-width: 120px;">Mac Address</th>
                        <th style="min-width: 150px;">البورتات</th>
                        <th style="min-width: 120px;">أنواع البورتات</th>
                        <th style="min-width: 130px;">البورتات النشطة</th>
                        <th style="min-width: 140px;">البورتات غير النشطة</th>
                        <th style="width: 80px;" class="text-center">تليفون</th>
                        <th style="min-width: 100px;">ID التليفون</th>
                        <th style="min-width: 110px;">بورت التليفون</th>
                        <th style="width: 100px;" class="text-center">نوع بورت التليفون</th>
                        <th style="width: 80px;" class="text-center">برينتر</th>
                        <th style="min-width: 110px;">نوع البرينتر</th>
                        <th style="min-width: 110px;">بورت البرينتر</th>
                        <th style="min-width: 100px;">من أدخل</th>
                        <th style="width: 110px;" class="text-center">التاريخ</th>
                        <th style="width: 100px;" class="text-center">إجراءات</th>
                    </tr>
                </thead>
                <tbody id="data-table-tbody">
                    @forelse($allRecords as $record)
                    <tr class="align-middle">
                        <td data-label="#" class="text-center"><span class="badge bg-secondary">{{ $record->id }}</span></td>
                        <td data-label="المبني"><strong class="text-primary">{{ $record->building }}</strong></td>
                        <td data-label="الدور" class="text-center">{{ $record->floor ?? '-' }}</td>
                        <td data-label="المكتب">{{ $record->office ?? '-' }}</td>
                        <td data-label="الإدارة">{{ $record->department ?? '-' }}</td>
                        <td data-label="الموظف">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                <span class="fw-medium">{{ $record->employee_name }}</span>
                            </div>
                        </td>
                        <td data-label="نوع الجهاز">
                            @if($record->device_type)
                            <span class="badge bg-info text-dark">{{ $record->device_type }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="رقم الجهاز">
                            @if($record->employee_id)
                            <code class="text-dark">{{ $record->employee_id }}</code>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="Mac Address">
                            @if($record->mac_address)
                            <code class="text-primary small">{{ $record->mac_address }}</code>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="البورتات">
                            @if($record->ports_list)
                            <div class="ports-display" title="{{ $record->ports_list }}">
                                <small class="text-muted">{{ strlen($record->ports_list) > 30 ? substr($record->ports_list, 0, 30) . '...' : $record->ports_list }}</small>
                            </div>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="أنواع البورتات">
                            @if($record->port_types_list)
                            <small class="text-muted" title="{{ $record->port_types_list }}">{{ strlen($record->port_types_list) > 20 ? substr($record->port_types_list, 0, 20) . '...' : $record->port_types_list }}</small>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="البورتات النشطة">
                            @if($record->active_ports_list)
                                <span class="badge bg-success text-white" title="{{ $record->active_ports_list }}">{{ strlen($record->active_ports_list) > 25 ? substr($record->active_ports_list, 0, 25) . '...' : $record->active_ports_list }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="البورتات غير النشطة">
                            @if($record->inactive_ports_list)
                                <span class="badge bg-warning text-dark" title="{{ $record->inactive_ports_list }}">{{ strlen($record->inactive_ports_list) > 25 ? substr($record->inactive_ports_list, 0, 25) . '...' : $record->inactive_ports_list }}</span>
                            @else
                                <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="تليفون" class="text-center">
                            @if($record->has_phone)
                            <span class="badge bg-success"><i class="bi bi-telephone-fill"></i></span>
                            @else
                            <span class="badge bg-secondary"><i class="bi bi-x"></i></span>
                            @endif
                        </td>
                        <td data-label="ID التليفون">
                            @if($record->phone_id)
                            <code class="text-dark small">{{ $record->phone_id }}</code>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="بورت التليفون">
                            @if($record->phone_port)
                            <span class="badge bg-info text-dark">{{ $record->phone_port }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="نوع بورت التليفون" class="text-center">
                            @if($record->phone_port_type)
                            <span class="badge bg-info text-dark">{{ $record->phone_port_type }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="برينتر" class="text-center">
                            @if($record->has_printer)
                            <span class="badge bg-success"><i class="bi bi-printer-fill"></i></span>
                            @else
                            <span class="badge bg-secondary"><i class="bi bi-x"></i></span>
                            @endif
                        </td>
                        <td data-label="نوع البرينتر">
                            @if($record->printer_type)
                            <small>{{ $record->printer_type }}</small>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="بورت البرينتر">
                            @if($record->printer_port)
                            <span class="badge bg-info text-dark">{{ $record->printer_port }}</span>
                            @else
                            <span class="text-muted">-</span>
                            @endif
                        </td>
                        <td data-label="من أدخل">
                            <small class="text-muted">{{ $record->entered_by }}</small>
                        </td>
                        <td data-label="التاريخ" class="text-center">
                            <small class="text-muted">{{ $record->created_at->format('Y-m-d') }}</small>
                        </td>
                        <td data-label="إجراءات" class="text-center">
                            @if(auth()->user()->hasPermission('edit_data') || auth()->user()->hasPermission('delete_data'))
                            <div class="btn-group btn-group-sm">
                                @if(auth()->user()->hasPermission('edit_data'))
                                <a href="{{ route('data.edit', $record->id) }}" class="btn btn-outline-warning btn-sm" title="تعديل">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                @endif
                                @if(auth()->user()->hasPermission('delete_data'))
                                <form action="{{ route('data.delete', $record->id) }}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm" title="حذف">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                @endif
                            </div>
                            @else
                            <span class="text-muted small">-</span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="23" class="text-center py-5">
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
    @if($allRecords->hasPages())
    <div class="card-footer bg-white border-top">
        {{ $allRecords->links() }}
    </div>
    @endif
</div>

@push('styles')
<style>
.table-wrapper {
    max-height: 80vh;
    overflow-x: auto;
    overflow-y: auto;
}

.table-modern {
    font-size: 0.875rem;
    white-space: nowrap;
}

.table-modern thead th {
    position: sticky;
    top: 0;
    z-index: 10;
    background-color: #f8f9fa !important;
    font-weight: 600;
    border-bottom: 2px solid #dee2e6;
    padding: 0.75rem 0.5rem;
}

.table-modern tbody td {
    padding: 0.75rem 0.5rem;
    vertical-align: middle;
}

.table-modern tbody tr:hover {
    background-color: #f8f9fa;
}

.table-modern .badge {
    font-size: 0.75rem;
    padding: 0.35em 0.65em;
    font-weight: 500;
}

.table-modern code {
    font-size: 0.8rem;
    padding: 0.2rem 0.4rem;
    background-color: #f8f9fa;
    border-radius: 0.25rem;
}

.ports-display {
    max-width: 200px;
    overflow: hidden;
    text-overflow: ellipsis;
}

.table-modern .btn-sm {
    padding: 0.25rem 0.5rem;
    font-size: 0.75rem;
}

/* تحسين العرض على الشاشات الصغيرة */
@media (max-width: 768px) {
    .table-modern {
        font-size: 0.8rem;
    }
    
    .table-modern thead th,
    .table-modern tbody td {
        padding: 0.5rem 0.25rem;
    }
    
    .table-modern .badge {
        font-size: 0.7rem;
        padding: 0.25em 0.5em;
    }
}

/* تحسين شريط التمرير */
.table-wrapper::-webkit-scrollbar {
    height: 8px;
    width: 8px;
}

.table-wrapper::-webkit-scrollbar-track {
    background: #f1f1f1;
    border-radius: 4px;
}

.table-wrapper::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
}

.table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #555;
}
</style>
@endpush

@push('styles')
<style>
@keyframes table-row-fade-in {
    from { opacity: 0; }
    to { opacity: 1; }
}
.table-row-fade-in {
    animation: table-row-fade-in 0.4s ease-out forwards;
}
#refresh-icon.spinning {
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

function trunc(s, len) {
    if (!s) return '';
    s = String(s);
    return s.length > len ? s.slice(0, len) + '...' : s;
}

function buildRow(r) {
    const ports = trunc(r.ports_list, 30);
    const portTypes = trunc(r.port_types_list, 20);
    const active = trunc(r.active_ports_list, 25);
    const inactive = trunc(r.inactive_ports_list, 25);
    const floor = r.floor != null ? esc(r.floor) : '-';
    const office = r.office ? esc(r.office) : '-';
    const dept = r.department ? esc(r.department) : '-';
    const deviceType = r.device_type ? `<span class="badge bg-info text-dark">${esc(r.device_type)}</span>` : '<span class="text-muted">-</span>';
    const empId = r.employee_id ? `<code class="text-dark">${esc(r.employee_id)}</code>` : '<span class="text-muted">-</span>';
    const mac = r.mac_address ? `<code class="text-primary small">${esc(r.mac_address)}</code>` : '<span class="text-muted">-</span>';
    const portsTd = r.ports_list
        ? `<div class="ports-display" title="${esc(r.ports_list)}"><small class="text-muted">${esc(ports)}</small></div>`
        : '<span class="text-muted">-</span>';
    const portTypesTd = r.port_types_list
        ? `<small class="text-muted" title="${esc(r.port_types_list)}">${esc(portTypes)}</small>`
        : '<span class="text-muted">-</span>';
    const activeTd = r.active_ports_list
        ? `<span class="badge bg-success text-white" title="${esc(r.active_ports_list)}">${esc(active)}</span>`
        : '<span class="text-muted">-</span>';
    const inactiveTd = r.inactive_ports_list
        ? `<span class="badge bg-warning text-dark" title="${esc(r.inactive_ports_list)}">${esc(inactive)}</span>`
        : '<span class="text-muted">-</span>';
    const phone = r.has_phone
        ? '<span class="badge bg-success"><i class="bi bi-telephone-fill"></i></span>'
        : '<span class="badge bg-secondary"><i class="bi bi-x"></i></span>';
    const phoneId = r.phone_id ? `<code class="text-dark small">${esc(r.phone_id)}</code>` : '<span class="text-muted">-</span>';
    const phonePort = r.phone_port ? `<span class="badge bg-info text-dark">${esc(r.phone_port)}</span>` : '<span class="text-muted">-</span>';
    const phonePortType = r.phone_port_type ? `<span class="badge bg-info text-dark">${esc(r.phone_port_type)}</span>` : '<span class="text-muted">-</span>';
    const printer = r.has_printer
        ? '<span class="badge bg-success"><i class="bi bi-printer-fill"></i></span>'
        : '<span class="badge bg-secondary"><i class="bi bi-x"></i></span>';
    const printerType = r.printer_type ? `<small>${esc(r.printer_type)}</small>` : '<span class="text-muted">-</span>';
    const printerPort = r.printer_port ? `<span class="badge bg-info text-dark">${esc(r.printer_port)}</span>` : '<span class="text-muted">-</span>';
    const created = r.created_at ? esc(r.created_at) : '';

    let actions = '<span class="text-muted small">-</span>';
    if (r.can_edit || r.can_delete) {
        let btns = '';
        if (r.can_edit) btns += `<a href="{{ url('/data/edit') }}/${r.id}" class="btn btn-outline-warning btn-sm" title="تعديل"><i class="bi bi-pencil"></i></a>`;
        if (r.can_delete) {
            const csrf = document.getElementById('data-table')?.getAttribute('data-csrf') || '';
            btns += `<form action="{{ url('/data/delete') }}/${r.id}" method="POST" class="d-inline" onsubmit="return confirm('هل أنت متأكد من الحذف؟')">
                <input type="hidden" name="_token" value="${esc(csrf)}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" class="btn btn-outline-danger btn-sm" title="حذف"><i class="bi bi-trash"></i></button>
            </form>`;
        }
        actions = `<div class="btn-group btn-group-sm">${btns}</div>`;
    }

    return `<tr class="align-middle table-row-fade-in">
        <td data-label="#" class="text-center"><span class="badge bg-secondary">${esc(r.id)}</span></td>
        <td data-label="المبني"><strong class="text-primary">${esc(r.building)}</strong></td>
        <td data-label="الدور" class="text-center">${floor}</td>
        <td data-label="المكتب">${office}</td>
        <td data-label="الإدارة">${dept}</td>
        <td data-label="الموظف"><div class="d-flex align-items-center"><i class="bi bi-person-circle text-primary me-2"></i><span class="fw-medium">${esc(r.employee_name)}</span></div></td>
        <td data-label="نوع الجهاز">${deviceType}</td>
        <td data-label="رقم الجهاز">${empId}</td>
        <td data-label="Mac Address">${mac}</td>
        <td data-label="البورتات">${portsTd}</td>
        <td data-label="أنواع البورتات">${portTypesTd}</td>
        <td data-label="البورتات النشطة">${activeTd}</td>
        <td data-label="البورتات غير النشطة">${inactiveTd}</td>
        <td data-label="تليفون" class="text-center">${phone}</td>
        <td data-label="ID التليفون">${phoneId}</td>
        <td data-label="بورت التليفون">${phonePort}</td>
        <td data-label="نوع بورت التليفون" class="text-center">${phonePortType}</td>
        <td data-label="برينتر" class="text-center">${printer}</td>
        <td data-label="نوع البرينتر">${printerType}</td>
        <td data-label="بورت البرينتر">${printerPort}</td>
        <td data-label="من أدخل"><small class="text-muted">${esc(r.entered_by)}</small></td>
        <td data-label="التاريخ" class="text-center"><small class="text-muted">${created}</small></td>
        <td data-label="إجراءات" class="text-center">${actions}</td>
    </tr>`;
}

function renderEmpty() {
    return `<tr class="table-row-fade-in"><td colspan="23" class="text-center py-5"><div class="text-muted"><i class="bi bi-inbox" style="font-size: 3rem;"></i><p class="mt-3">لا توجد بيانات</p></div></td></tr>`;
}

function refreshTable() {
    const tbody = document.getElementById('data-table-tbody');
    const refreshBtn = document.getElementById('refresh-table-btn');
    const refreshIcon = document.getElementById('refresh-icon');
    
    if (!tbody) return;
    
    if (refreshIcon) refreshIcon.classList.add('spinning');
    if (refreshBtn) refreshBtn.disabled = true;
    
    fetch('{{ route("fetch.table.data") }}', { headers: { 'Accept': 'application/json' } })
        .then(function(res) { return res.json(); })
        .then(function(json) {
            const data = json.data || [];
            if (data.length === 0) {
                tbody.innerHTML = renderEmpty();
            } else {
                tbody.innerHTML = data.map(buildRow).join('');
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

function clearAllData() {
    if (confirm('هل أنت متأكد من حذف جميع البيانات؟ هذا الإجراء لا يمكن التراجع عنه!')) {
        if (confirm('تأكيد نهائي: هل أنت متأكد تماماً؟')) {
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '{{ route('data.clear-all') }}';
            form.innerHTML = '@csrf';
            document.body.appendChild(form);
            form.submit();
        }
    }
}
</script>
@endpush
@endsection
