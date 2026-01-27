<?php

namespace App\Http\Controllers;

use App\Models\Building;
use App\Models\DeviceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

class SettingsController extends Controller
{
    public function index()
    {
        $buildings = Building::orderBy('name')->get();
        $deviceTypes = DeviceType::orderBy('name')->get();
        return view('settings.index', compact('buildings', 'deviceTypes'));
    }
    
    public function storeBuilding(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:buildings,name',
        ]);
        
        Building::create(['name' => $request->name]);
        
        return back()->with('success', 'تم الإضافة بنجاح');
    }
    
    public function updateBuilding(Request $request, $id)
    {
        $building = Building::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:100|unique:buildings,name,' . $id,
        ]);
        
        $building->update(['name' => $request->name]);
        
        return back()->with('success', 'تم تحديث المبنى بنجاح');
    }
    
    public function destroyBuilding($id)
    {
        $building = Building::findOrFail($id);
        $building->delete();
        
        return back()->with('success', 'تم حذف المبنى بنجاح');
    }
    
    public function storeDeviceType(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100|unique:device_types,name',
        ]);
        
        DeviceType::create(['name' => $request->name]);
        
        return back()->with('success', 'تم الإضافة بنجاح');
    }
    
    public function updateDeviceType(Request $request, $id)
    {
        $deviceType = DeviceType::findOrFail($id);
        
        $request->validate([
            'name' => 'required|string|max:100|unique:device_types,name,' . $id,
        ]);
        
        $deviceType->update(['name' => $request->name]);
        
        return back()->with('success', 'تم تحديث نوع الجهاز بنجاح');
    }
    
    public function destroyDeviceType($id)
    {
        $deviceType = DeviceType::findOrFail($id);
        $deviceType->delete();
        
        return back()->with('success', 'تم حذف نوع الجهاز بنجاح');
    }
    
    public function permissions()
    {
        $permissions = config('permissions', []);
        return view('settings.permissions', compact('permissions'));
    }
    
    public function updatePermissions(Request $request)
    {
        $roles = ['admin', 'manager', 'support'];
        $permissionKeys = [
            'dashboard', 'add_data', 'view_all_data', 'edit_data', 
            'delete_data', 'export_excel', 'manage_users', 
            'manage_settings', 'view_profile'
        ];
        
        $newPermissions = [];
        
        foreach ($roles as $role) {
            $newPermissions[$role] = [];
            foreach ($permissionKeys as $key) {
                $newPermissions[$role][$key] = $request->has("permissions.{$role}.{$key}") ? true : false;
            }
        }
        
        // حفظ في ملف config
        $configPath = config_path('permissions.php');
        $content = "<?php\n\nreturn [\n";
        
        foreach ($newPermissions as $role => $perms) {
            $content .= "    '{$role}' => [\n";
            foreach ($perms as $key => $value) {
                $valueStr = $value ? 'true' : 'false';
                $content .= "        '{$key}' => {$valueStr},\n";
            }
            $content .= "    ],\n\n";
        }
        
        $content .= "];\n";
        
        file_put_contents($configPath, $content);
        
        // مسح الكاش
        /** @var \Illuminate\Contracts\Console\Kernel $artisan */
        Artisan::call('config:clear');
        
        return back()->with('success', 'تم تحديث الصلاحيات بنجاح');
    }
}
