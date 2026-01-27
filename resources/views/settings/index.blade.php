@extends('layouts.app')

@section('title', 'الإعدادات')

@section('content')
<div class="row">
    <div class="col-12 col-md-6">
        <div class="card modern-card mb-4 border-0 shadow-sm">
            <div class="card-header modern-card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-building text-primary"></i> إدارة المباني</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.buildings.store') }}">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="text" name="name" class="form-control" placeholder="اسم المبنى" required>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-plus"></i> إضافة
                        </button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-modern table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>اسم المبنى</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($buildings as $building)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $building->id }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('settings.buildings.update', $building->id) }}" 
                                          class="d-inline building-edit-form" id="building-form-{{ $building->id }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" class="form-control form-control-sm d-inline-block" 
                                               value="{{ $building->name }}" 
                                               required
                                               style="min-width: 150px; max-width: 300px;"
                                               onblur="if(this.value.trim() && this.value !== '{{ $building->name }}') this.form.submit()">
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-warning" 
                                                onclick="editBuilding({{ $building->id }}, '{{ $building->name }}')"
                                                title="تعديل">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('settings.buildings.destroy', $building->id) }}" method="POST" 
                                              class="d-inline" 
                                              onsubmit="return confirm('هل أنت متأكد من حذف المبنى \"{{ $building->name }}\"؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2 mb-0">لا توجد مباني</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="card modern-card mb-4 border-0 shadow-sm">
            <div class="card-header modern-card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-device-hdd text-success"></i> إدارة أنواع الأجهزة</h5>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('settings.device-types.store') }}">
                    @csrf
                    <div class="input-group mb-3">
                        <input type="text" name="name" class="form-control" placeholder="نوع الجهاز" required>
                        <button type="submit" class="btn btn-success">
                            <i class="bi bi-plus"></i> إضافة
                        </button>
                    </div>
                </form>
                <div class="table-responsive">
                    <table class="table table-modern table-hover mb-0">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>نوع الجهاز</th>
                                <th class="text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($deviceTypes as $type)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $type->id }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('settings.device-types.update', $type->id) }}" 
                                          class="d-inline device-type-edit-form" id="device-type-form-{{ $type->id }}">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" class="form-control form-control-sm d-inline-block" 
                                               value="{{ $type->name }}" 
                                               required
                                               style="min-width: 150px; max-width: 300px;"
                                               onblur="if(this.value.trim() && this.value !== '{{ $type->name }}') this.form.submit()">
                                    </form>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-outline-warning" 
                                                onclick="editDeviceType({{ $type->id }}, '{{ $type->name }}')"
                                                title="تعديل">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('settings.device-types.destroy', $type->id) }}" method="POST" 
                                              class="d-inline" 
                                              onsubmit="return confirm('هل أنت متأكد من حذف نوع الجهاز \"{{ $type->name }}\"؟')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger" title="حذف">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted py-4">
                                    <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                    <p class="mt-2 mb-0">لا توجد أنواع أجهزة</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card modern-card mb-4 border-0 shadow-sm">
            <div class="card-header modern-card-header bg-white border-bottom">
                <h5 class="mb-0"><i class="bi bi-shield-check text-warning"></i> إدارة الصلاحيات</h5>
            </div>
            <div class="card-body">
                <p class="text-muted mb-3">قم بتحديد الصلاحيات المتاحة لكل دور في النظام</p>
                <a href="{{ route('settings.permissions') }}" class="btn btn-warning">
                    <i class="bi bi-shield-check"></i> إدارة الصلاحيات
                </a>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function editBuilding(id, currentName) {
    const form = document.getElementById('building-form-' + id);
    const input = form.querySelector('input[name="name"]');
    input.focus();
    input.select();
}

function editDeviceType(id, currentName) {
    const form = document.getElementById('device-type-form-' + id);
    const input = form.querySelector('input[name="name"]');
    input.focus();
    input.select();
}

// Prevent form submission on Enter key in edit inputs
document.querySelectorAll('.building-edit-form input, .device-type-edit-form input').forEach(input => {
    input.addEventListener('keydown', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            this.blur();
        }
    });
});
</script>
@endpush
@endsection
