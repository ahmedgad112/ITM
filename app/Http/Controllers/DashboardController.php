<?php

namespace App\Http\Controllers;

use App\Models\OfficeData;
use App\Models\Building;
use App\Models\DeviceType;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    private function applyFilters($query, Request $request)
    {
        if ($request->filled('building')) {
            $query->where('building', $request->building);
        }
        
        if ($request->filled('floor')) {
            $query->where('floor', $request->floor);
        }
        
        if ($request->filled('office')) {
            $query->where('office', 'like', '%' . $request->office . '%');
        }
        
        if ($request->filled('department')) {
            $query->where('department', 'like', '%' . $request->department . '%');
        }
        
        if ($request->filled('employee_name')) {
            $query->where('employee_name', 'like', '%' . $request->employee_name . '%');
        }
        
        if ($request->filled('device_type')) {
            $query->where('device_type', $request->device_type);
        }
        
        if ($request->filled('entered_by')) {
            $query->where('entered_by_username', $request->entered_by);
        }
        
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        if ($request->filled('employee_id')) {
            $query->where('employee_id', 'like', '%' . $request->employee_id . '%');
        }
        
        if ($request->filled('mac_address')) {
            $query->where('mac_address', 'like', '%' . $request->mac_address . '%');
        }
        
        if ($request->filled('has_phone') && $request->has_phone !== 'all') {
            $query->where('has_phone', $request->has_phone === 'yes' ? 1 : 0);
        }
        
        if ($request->filled('has_printer') && $request->has_printer !== 'all') {
            $query->where('has_printer', $request->has_printer === 'yes' ? 1 : 0);
        }
        
        if ($request->filled('active_ports_only') && $request->active_ports_only == '1') {
            $query->whereNotNull('active_ports_list')->where('active_ports_list', '!=', '');
        }
        
        if ($request->filled('inactive_ports_only') && $request->inactive_ports_only == '1') {
            $query->where(function($q) {
                $q->whereNull('inactive_ports_list')
                  ->orWhere('inactive_ports_list', '!=', '');
            });
        }
        
        return $query;
    }
    
    public function adminDashboard(Request $request)
    {
        $query = OfficeData::query();
        $query = $this->applyFilters($query, $request);
        
        $totalRecords = OfficeData::count();
        $totalBuildings = OfficeData::distinct('building')->count('building');
        $totalEmployees = OfficeData::distinct('employee_name')->count('employee_name');
        $todayRecords = OfficeData::whereDate('created_at', today())->count();
        
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        
        $lastRecords = $query->orderBy('created_at', 'desc')->limit(10)->get();
        $allRecords = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('dashboard.admin', compact(
            'totalRecords', 'totalBuildings', 'totalEmployees', 'todayRecords',
            'buildings', 'deviceTypes', 'users', 'lastRecords', 'allRecords'
        ));
    }
    
    public function managerDashboard(Request $request)
    {
        $query = OfficeData::query();
        $query = $this->applyFilters($query, $request);
        
        $totalRecords = OfficeData::count();
        $totalBuildings = OfficeData::distinct('building')->count('building');
        $totalEmployees = OfficeData::distinct('employee_name')->count('employee_name');
        $todayRecords = OfficeData::whereDate('created_at', today())->count();
        
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        
        $lastRecords = $query->orderBy('created_at', 'desc')->limit(10)->get();
        $allRecords = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('dashboard.manager', compact(
            'totalRecords', 'totalBuildings', 'totalEmployees', 'todayRecords',
            'buildings', 'deviceTypes', 'users', 'lastRecords', 'allRecords'
        ));
    }
    
    public function supportDashboard(Request $request)
    {
        $query = OfficeData::query();
        $query = $this->applyFilters($query, $request);
        
        $totalRecords = OfficeData::count();
        $totalBuildings = OfficeData::distinct('building')->count('building');
        $totalEmployees = OfficeData::distinct('employee_name')->count('employee_name');
        $todayRecords = OfficeData::whereDate('created_at', today())->count();
        
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        
        $lastRecords = $query->orderBy('created_at', 'desc')->limit(10)->get();
        $allRecords = $query->orderBy('created_at', 'desc')->paginate(20);
        
        return view('dashboard.support', compact(
            'totalRecords', 'totalBuildings', 'totalEmployees', 'todayRecords',
            'buildings', 'deviceTypes', 'users', 'lastRecords', 'allRecords'
        ));
    }
    
    public function dataTable(Request $request)
    {
        $query = OfficeData::query();
        $query = $this->applyFilters($query, $request);
        
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        $users = User::orderBy('name')->get();
        
        $allRecords = $query->orderBy('created_at', 'desc')->paginate(50);
        
        return view('data.table', compact('allRecords', 'buildings', 'deviceTypes', 'users'));
    }
}
