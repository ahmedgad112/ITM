@extends('layouts.app')

@section('title', 'تعديل البيانات')

@section('content')
<div class="card modern-card border-0 shadow-sm">
    <div class="card-header modern-card-header bg-white border-bottom">
        <h5 class="mb-0"><i class="bi bi-pencil text-warning"></i> تعديل البيانات</h5>
    </div>
    <div class="card-body form-modern">
        <form method="POST" action="{{ route('data.update', $data->id) }}">
            @csrf
            @method('PUT')
            
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">اسم المبني <span class="text-danger">*</span></label>
                    <select name="building" class="form-select" required>
                        @foreach($buildings as $building)
                        <option value="{{ $building->name }}" {{ $data->building == $building->name ? 'selected' : '' }}>
                            {{ $building->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">الدور</label>
                    <input type="number" name="floor" class="form-control" value="{{ $data->floor }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">رقم المكتب</label>
                    <input type="text" name="office" class="form-control" value="{{ $data->office }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">الإدارة</label>
                    <input type="text" name="department" class="form-control" value="{{ $data->department }}">
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">اسم الموظف <span class="text-danger">*</span></label>
                    <input type="text" name="employee_name" class="form-control" value="{{ $data->employee_name }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">نوع الجهاز</label>
                    <select name="device_type" class="form-select device-type-select" onchange="toggleDeviceTypeOther(this)">
                        <option value="">اختر النوع</option>
                        @foreach($deviceTypes as $type)
                        <option value="{{ $type->name }}" 
                                {{ $data->device_type == $type->name ? 'selected' : '' }}
                                {{ in_array(strtolower($type->name), ['جهاز آخر', 'other', 'أخرى']) ? 'data-is-other="true"' : '' }}>
                            {{ $type->name }}
                        </option>
                        @endforeach
                        @if($data->device_type && !$deviceTypes->contains('name', $data->device_type))
                        <option value="{{ $data->device_type }}" selected data-is-other="true">
                            {{ $data->device_type }} (مخصص)
                        </option>
                        @endif
                    </select>
                    <input type="text" name="device_type_other" 
                           class="form-control mt-2 device-type-other" 
                           placeholder="أدخل نوع الجهاز" 
                           value="{{ $data->device_type && !$deviceTypes->contains('name', $data->device_type) ? $data->device_type : '' }}"
                           style="display: {{ $data->device_type && !$deviceTypes->contains('name', $data->device_type) ? 'block' : 'none' }};">
                </div>
                <div class="col-md-3">
                    <label class="form-label">رقم الجهاز</label>
                    <input type="text" name="employee_id" class="form-control" value="{{ $data->employee_id }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Mac Address</label>
                    <input type="text" name="mac_address" class="form-control" value="{{ $data->mac_address }}">
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label">البورتات</label>
                <div id="portsContainer">
                    @foreach($ports as $index => $port)
                    <div class="port-item mb-2 d-flex gap-2">
                        <input type="text" name="ports[{{ $index }}][number]" class="form-control port-number-input" 
                               value="{{ $port['number'] }}" required data-port-id="port_{{ $index }}">
                        <select name="ports[{{ $index }}][type]" class="form-select" style="width: 150px;" required>
                            <option value="D" {{ $port['type'] == 'D' ? 'selected' : '' }}>D</option>
                            <option value="T" {{ $port['type'] == 'T' ? 'selected' : '' }}>T</option>
                        </select>
                        <button type="button" class="btn btn-sm btn-danger" onclick="removePort(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                    @endforeach
                </div>
                <button type="button" class="btn btn-sm btn-success" onclick="addPort()">
                    <i class="bi bi-plus"></i> إضافة بورت
                </button>
            </div>

            <div class="mb-4">
                <label class="form-label">البورتات النشطة (اختيار من البورتات المدخلة)</label>
                <div id="activePortsContainer"></div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-2">
                    <label class="form-label">هل يوجد تليفون؟</label>
                    <select name="has_phone" class="form-select" id="hasPhone" onchange="togglePhoneFields()">
                        <option value="0" {{ !$data->has_phone ? 'selected' : '' }}>لا</option>
                        <option value="1" {{ $data->has_phone ? 'selected' : '' }}>نعم</option>
                    </select>
                </div>
                <div class="col-md-3" id="phoneFields" style="display: {{ $data->has_phone ? 'block' : 'none' }};">
                    <label class="form-label">ID التليفون</label>
                    <input type="text" name="phone_id" class="form-control" value="{{ $data->phone_id }}">
                </div>
                <div class="col-md-3" id="phonePortField" style="display: {{ $data->has_phone ? 'block' : 'none' }};">
                    <label class="form-label">بورت التليفون</label>
                    <select name="phone_port" class="form-select" id="phonePortSelect">
                        <option value="">اختر البورت</option>
                    </select>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-2">
                    <label class="form-label">هل يوجد برينتر؟</label>
                    <select name="has_printer" class="form-select" id="hasPrinter" onchange="togglePrinterFields()">
                        <option value="0" {{ !$data->has_printer ? 'selected' : '' }}>لا</option>
                        <option value="1" {{ $data->has_printer ? 'selected' : '' }}>نعم</option>
                    </select>
                </div>
                <div class="col-md-3" id="printerFields" style="display: {{ $data->has_printer ? 'block' : 'none' }};">
                    <label class="form-label">نوع البرينتر</label>
                    <input type="text" name="printer_type" class="form-control" value="{{ $data->printer_type }}">
                </div>
                <div class="col-md-3" id="printerPortField" style="display: {{ $data->has_printer ? 'block' : 'none' }};">
                    <label class="form-label">بورت البرينتر</label>
                    <select name="printer_port" class="form-select" id="printerPortSelect">
                        <option value="">اختر البورت</option>
                    </select>
                </div>
            </div>

            <div class="mt-4">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-save"></i> حفظ التعديلات
                </button>
                <a href="{{ route('data.table') }}" class="btn btn-secondary">
                    <i class="bi bi-x-circle"></i> إلغاء
                </a>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
let portIndex = {{ count($ports) }};
const activePorts = @json($activePorts ?? []);

function updatePhonePortSelect() {
    const phonePortSelect = document.getElementById('phonePortSelect');
    if (!phonePortSelect) return;
    
    const portInputs = document.querySelectorAll('input[name^="ports"][name$="[number]"]');
    const currentValue = phonePortSelect.value || '{{ $data->phone_port ?? "" }}';
    
    // Clear existing options except the first one
    phonePortSelect.innerHTML = '<option value="">اختر البورت</option>';
    
    // Get unique port values
    const portValues = [];
    portInputs.forEach(input => {
        const portValue = input.value.trim();
        if (portValue && !portValues.includes(portValue)) {
            portValues.push(portValue);
        }
    });
    
    // Add options
    portValues.forEach(portValue => {
        const option = document.createElement('option');
        option.value = portValue;
        option.textContent = portValue;
        if (portValue === currentValue) {
            option.selected = true;
        }
        phonePortSelect.appendChild(option);
    });
    
    // If current value is not in the list, add it
    if (currentValue && !portValues.includes(currentValue)) {
        const option = document.createElement('option');
        option.value = currentValue;
        option.textContent = currentValue;
        option.selected = true;
        phonePortSelect.appendChild(option);
    }
}

function updatePrinterPortSelect() {
    const printerPortSelect = document.getElementById('printerPortSelect');
    if (!printerPortSelect) return;
    
    const portInputs = document.querySelectorAll('input[name^="ports"][name$="[number]"]');
    const currentValue = printerPortSelect.value || '{{ $data->printer_port ?? "" }}';
    
    // Clear existing options except the first one
    printerPortSelect.innerHTML = '<option value="">اختر البورت</option>';
    
    // Get unique port values
    const portValues = [];
    portInputs.forEach(input => {
        const portValue = input.value.trim();
        if (portValue && !portValues.includes(portValue)) {
            portValues.push(portValue);
        }
    });
    
    // Add options
    portValues.forEach(portValue => {
        const option = document.createElement('option');
        option.value = portValue;
        option.textContent = portValue;
        if (portValue === currentValue) {
            option.selected = true;
        }
        printerPortSelect.appendChild(option);
    });
    
    // If current value is not in the list, add it
    if (currentValue && !portValues.includes(currentValue)) {
        const option = document.createElement('option');
        option.value = currentValue;
        option.textContent = currentValue;
        option.selected = true;
        printerPortSelect.appendChild(option);
    }
}

function addPort() {
    const container = document.getElementById('portsContainer');
    const newItem = document.createElement('div');
    newItem.className = 'port-item mb-2 d-flex gap-2';
    const portId = `port_${portIndex}`;
    newItem.innerHTML = `
        <input type="text" name="ports[${portIndex}][number]" class="form-control port-number-input" 
               placeholder="رقم البورت" required data-port-id="${portId}">
        <select name="ports[${portIndex}][type]" class="form-select" style="width: 150px;" required>
            <option value="D">D</option>
            <option value="T">T</option>
        </select>
        <button type="button" class="btn btn-sm btn-danger" onclick="removePort(this)">
            <i class="bi bi-trash"></i>
        </button>
    `;
    container.appendChild(newItem);
    
    // Add event listener to the new port input
    const newInput = newItem.querySelector('.port-number-input');
    newInput.addEventListener('input', function() {
        updateActivePorts();
        updatePhonePortSelect();
        updatePrinterPortSelect();
    });
    newInput.addEventListener('blur', function() {
        updateActivePorts();
        updatePhonePortSelect();
        updatePrinterPortSelect();
    });
    
    portIndex++;
    updateActivePorts();
    updatePhonePortSelect();
    updatePrinterPortSelect();
}

function removePort(btn) {
    btn.closest('.port-item').remove();
    updateActivePorts();
    updatePhonePortSelect();
    updatePrinterPortSelect();
}

function updateActivePorts() {
    const container = document.getElementById('activePortsContainer');
    const portInputs = document.querySelectorAll('input[name^="ports"][name$="[number]"]');
    container.innerHTML = '';
    
    portInputs.forEach((input, index) => {
        const portValue = input.value.trim();
        const portId = input.getAttribute('data-port-id') || `port_${index}`;
        const displayValue = portValue || `بورت ${index + 1}`;
        
        // Check if this port is in the active ports list
        const isActive = activePorts.includes(portValue) || (portValue && activePorts.includes(portValue));
        
        const checkbox = document.createElement('div');
        checkbox.className = 'form-check form-check-inline mb-2';
        
        // Use actual port value, or use a temporary identifier that will be updated
        const checkboxValue = portValue || `temp_port_${index}`;
        checkbox.innerHTML = `
            <input class="form-check-input active-port-checkbox" type="checkbox" name="active_ports[]" 
                   value="${checkboxValue}" id="${portId}" 
                   data-port-index="${index}"
                   data-port-input="${input.name}"
                   ${isActive ? 'checked' : ''}>
            <label class="form-check-label" for="${portId}">
                ${displayValue}
                ${!portValue ? '<span class="text-muted small">(لم يتم إدخاله)</span>' : ''}
            </label>
        `;
        container.appendChild(checkbox);
        
        // Update checkbox value when input changes
        input.addEventListener('input', function() {
            const checkbox = document.getElementById(portId);
            if (checkbox) {
                const newValue = this.value.trim();
                if (newValue) {
                    checkbox.value = newValue;
                    const label = checkbox.nextElementSibling;
                    if (label) {
                        label.innerHTML = newValue;
                    }
                    // Check if this port was previously active
                    if (activePorts.includes(newValue)) {
                        checkbox.checked = true;
                    }
                } else {
                    checkbox.value = `temp_port_${index}`;
                    const label = checkbox.nextElementSibling;
                    if (label) {
                        label.innerHTML = `بورت ${index + 1} <span class="text-muted small">(لم يتم إدخاله)</span>`;
                    }
                }
            }
            // Update phone and printer port selects
            updatePhonePortSelect();
            updatePrinterPortSelect();
        });
    });
    
    // If no ports, show message
    if (container.children.length === 0) {
        container.innerHTML = '<p class="text-muted small">أدخل البورتات أولاً</p>';
    }
    
    // Update phone and printer port selects
    updatePhonePortSelect();
    updatePrinterPortSelect();
}

// Add event listeners to all existing port inputs
document.querySelectorAll('input[name^="ports"][name$="[number]"]').forEach(input => {
    input.addEventListener('input', function() {
        updateActivePorts();
        updatePhonePortSelect();
        updatePrinterPortSelect();
    });
    input.addEventListener('blur', function() {
        updateActivePorts();
        updatePhonePortSelect();
        updatePrinterPortSelect();
    });
});

// Clean temporary port values before form submission
document.querySelector('form').addEventListener('submit', function(e) {
    const checkboxes = document.querySelectorAll('.active-port-checkbox:checked');
    checkboxes.forEach(checkbox => {
        if (checkbox.value.startsWith('temp_port_')) {
            // Get the actual port value from the input
            const portIndex = checkbox.getAttribute('data-port-index');
            const portInputs = document.querySelectorAll('input[name^="ports"][name$="[number]"]');
            const portInput = Array.from(portInputs)[portIndex];
            if (portInput && portInput.value.trim()) {
                checkbox.value = portInput.value.trim();
            } else {
                // Remove checkbox if port has no value
                checkbox.checked = false;
            }
        }
    });
});

// Initial update
updateActivePorts();
updatePhonePortSelect();
updatePrinterPortSelect();

function togglePhoneFields() {
    const hasPhone = document.getElementById('hasPhone').value == '1';
    document.getElementById('phoneFields').style.display = hasPhone ? 'block' : 'none';
    document.getElementById('phonePortField').style.display = hasPhone ? 'block' : 'none';
}

function togglePrinterFields() {
    const hasPrinter = document.getElementById('hasPrinter').value == '1';
    document.getElementById('printerFields').style.display = hasPrinter ? 'block' : 'none';
    document.getElementById('printerPortField').style.display = hasPrinter ? 'block' : 'none';
}

function toggleDeviceTypeOther(selectElement) {
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const selectedValue = selectedOption.value.toLowerCase();
    const isOther = selectedOption.getAttribute('data-is-other') === 'true' || 
                    selectedValue === 'other' || 
                    selectedValue === 'جهاز آخر' || 
                    selectedValue === 'أخرى';
    
    const otherInput = selectElement.parentElement.querySelector('.device-type-other');
    
    if (otherInput) {
        if (isOther) {
            otherInput.style.display = 'block';
            otherInput.required = true;
            otherInput.focus();
        } else {
            otherInput.style.display = 'none';
            otherInput.required = false;
            otherInput.value = '';
        }
    }
}

// Update device_type value before form submission
document.querySelector('form').addEventListener('submit', function(e) {
    const select = document.querySelector('.device-type-select');
    const selectedOption = select.options[select.selectedIndex];
    const isOther = selectedOption.getAttribute('data-is-other') === 'true';
    const otherInput = document.querySelector('.device-type-other');
    
    if (isOther && otherInput && otherInput.value.trim()) {
        // Use the custom value from the other input
        select.value = otherInput.value.trim();
    }
});
</script>
@endpush
@endsection
