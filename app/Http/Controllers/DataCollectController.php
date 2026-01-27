<?php

namespace App\Http\Controllers;

use App\Models\OfficeData;
use App\Models\Building;
use App\Models\DeviceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DataCollectController extends Controller
{
    public function showForm()
    {
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        return view('data.collect', compact('buildings', 'deviceTypes'));
    }
    
    public function store(Request $request)
    {
        // Clean empty mac_address fields before validation
        if ($request->has('employees')) {
            $employees = $request->input('employees', []);
            foreach ($employees as $key => $employee) {
                if (isset($employee['mac_address'])) {
                    $macAddress = trim($employee['mac_address']);
                    if ($macAddress === '') {
                        $employees[$key]['mac_address'] = null;
                    } else {
                        $employees[$key]['mac_address'] = $macAddress;
                    }
                }
            }
            $request->merge(['employees' => $employees]);
        }
        
        $request->validate([
            'building' => 'required|string|max:100',
            'floor' => 'nullable|integer',
            'office' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'employees' => 'required|array|min:1',
            'employees.*.name' => 'required|string|max:100',
            'employees.*.device_type' => 'nullable|string|max:255',
            'employees.*.employee_id' => 'nullable|string|max:50',
            'employees.*.mac_address' => 'nullable|string|max:17',
            'ports' => 'required|array|min:1',
            'ports.*.number' => 'required|string|max:50',
            'ports.*.type' => 'required|in:D,T',
            'active_ports' => 'nullable|array',
            'has_phone' => 'nullable|boolean',
            'phone_id' => 'required_if:has_phone,1|nullable|string|max:50',
            'phone_port' => 'required_if:has_phone,1|nullable|string|max:50',
            'phone_port_type' => 'nullable|string|max:10',
            'has_printer' => 'nullable|boolean',
            'printer_type' => 'required_if:has_printer,1|nullable|string|max:100',
            'printer_port' => 'required_if:has_printer,1|nullable|string|max:50',
        ], [
            'employees.*.mac_address.max' => 'حقل MAC Address يجب ألا يتجاوز 17 حرفاً',
        ]);
        
        $portsList = [];
        $portTypesList = [];
        foreach ($request->ports as $port) {
            $portsList[] = $port['number'];
            $portTypesList[] = $port['type'];
        }
        
        $activePortsList = $request->active_ports ?? [];
        $inactivePortsList = array_diff($portsList, $activePortsList);
        
        $user = Auth::user();
        
        foreach ($request->employees as $employee) {
            // Clean mac_address - convert empty string to null and trim
            $macAddress = isset($employee['mac_address']) && trim($employee['mac_address']) !== '' 
                ? trim($employee['mac_address']) 
                : null;
            
            OfficeData::create([
                'building' => $request->building,
                'floor' => $request->floor,
                'office' => $request->office,
                'department' => $request->department,
                'employee_name' => $employee['name'],
                'device_type' => $employee['device_type'],
                'employee_id' => $employee['employee_id'],
                'mac_address' => $macAddress,
                'ports_list' => implode(',', $portsList),
                'port_types_list' => implode(',', $portTypesList),
                'active_port' => !empty($activePortsList) ? $activePortsList[0] : null,
                'active_ports_list' => !empty($activePortsList) ? implode(',', $activePortsList) : null,
                'inactive_ports_list' => !empty($inactivePortsList) ? implode(',', $inactivePortsList) : null,
                'has_phone' => $request->has_phone ?? false,
                'phone_id' => $request->phone_id ?? null,
                'phone_port' => $request->phone_port ?? null,
                'phone_port_type' => $request->phone_port_type ?? null,
                'has_printer' => $request->has_printer ?? false,
                'printer_type' => $request->printer_type ?? null,
                'printer_port' => $request->printer_port ?? null,
                'entered_by' => $user->name,
                'entered_by_username' => $user->username,
            ]);
        }
        
        return redirect()->route('data.collect')->with('success', 'تم حفظ البيانات بنجاح!');
    }
    
    public function edit($id)
    {
        $data = OfficeData::findOrFail($id);
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        
        $ports = [];
        $portsList = explode(',', $data->ports_list);
        $portTypesList = explode(',', $data->port_types_list);
        foreach ($portsList as $index => $port) {
            $ports[] = [
                'number' => $port,
                'type' => $portTypesList[$index] ?? 'D',
            ];
        }
        
        $activePorts = $data->active_ports_list ? explode(',', $data->active_ports_list) : [];
        
        return view('data.edit', compact('data', 'buildings', 'deviceTypes', 'ports', 'activePorts'));
    }
    
    public function update(Request $request, $id)
    {
        $data = OfficeData::findOrFail($id);
        
        $request->validate([
            'building' => 'required|string|max:100',
            'floor' => 'nullable|integer',
            'office' => 'nullable|string|max:50',
            'department' => 'nullable|string|max:100',
            'employee_name' => 'required|string|max:100',
            'device_type' => 'nullable|string|max:255',
            'employee_id' => 'nullable|string|max:50',
            'mac_address' => 'nullable|string|max:17',
            'ports' => 'required|array|min:1',
            'ports.*.number' => 'required|string|max:50',
            'ports.*.type' => 'required|in:D,T',
            'active_ports' => 'nullable|array',
            'has_phone' => 'nullable|boolean',
            'phone_id' => 'required_if:has_phone,1|nullable|string|max:50',
            'phone_port' => 'required_if:has_phone,1|nullable|string|max:50',
            'phone_port_type' => 'nullable|string|max:10',
            'has_printer' => 'nullable|boolean',
            'printer_type' => 'required_if:has_printer,1|nullable|string|max:100',
            'printer_port' => 'required_if:has_printer,1|nullable|string|max:50',
        ]);
        
        $portsList = [];
        $portTypesList = [];
        foreach ($request->ports as $port) {
            $portsList[] = $port['number'];
            $portTypesList[] = $port['type'];
        }
        
        $activePortsList = $request->active_ports ?? [];
        $inactivePortsList = array_diff($portsList, $activePortsList);
        
        $data->update([
            'building' => $request->building,
            'floor' => $request->floor,
            'office' => $request->office,
            'department' => $request->department,
            'employee_name' => $request->employee_name,
            'device_type' => $request->device_type,
            'employee_id' => $request->employee_id,
            'mac_address' => $request->mac_address ?? null,
            'ports_list' => implode(',', $portsList),
            'port_types_list' => implode(',', $portTypesList),
            'active_port' => !empty($activePortsList) ? $activePortsList[0] : null,
            'active_ports_list' => !empty($activePortsList) ? implode(',', $activePortsList) : null,
            'inactive_ports_list' => !empty($inactivePortsList) ? implode(',', $inactivePortsList) : null,
            'has_phone' => $request->has_phone ?? false,
            'phone_id' => $request->phone_id ?? null,
            'phone_port' => $request->phone_port ?? null,
            'phone_port_type' => $request->phone_port_type ?? null,
            'has_printer' => $request->has_printer ?? false,
            'printer_type' => $request->printer_type ?? null,
            'printer_port' => $request->printer_port ?? null,
        ]);
        
        return redirect()->route('data.table')->with('success', 'تم تحديث البيانات بنجاح');
    }
    
    public function destroy($id)
    {
        $data = OfficeData::findOrFail($id);
        $data->delete();
        
        return back()->with('success', 'تم حذف البيانات بنجاح');
    }
    
    public function clearAll()
    {
        OfficeData::truncate();
        return back()->with('success', 'تم حذف جميع البيانات بنجاح');
    }
}
