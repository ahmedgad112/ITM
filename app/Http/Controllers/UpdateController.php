<?php

namespace App\Http\Controllers;

use App\Models\OfficeData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateController extends Controller
{
    public function fetchTableData(Request $request): JsonResponse
    {
        $records = OfficeData::query()
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        $canEdit = $user && $user->hasPermission('edit_data');
        $canDelete = $user && $user->hasPermission('delete_data');

        $data = $records->map(function ($record) use ($canEdit, $canDelete) {
            return [
                'id' => $record->id,
                'building' => $record->building,
                'floor' => $record->floor,
                'office' => $record->office,
                'department' => $record->department,
                'employee_name' => $record->employee_name,
                'employee_id' => $record->employee_id,
                'device_type' => $record->device_type,
                'mac_address' => $record->mac_address,
                'ports_list' => $record->ports_list,
                'port_types_list' => $record->port_types_list,
                'active_ports_list' => $record->active_ports_list,
                'inactive_ports_list' => $record->inactive_ports_list,
                'has_phone' => (bool) $record->has_phone,
                'phone_id' => $record->phone_id,
                'phone_port' => $record->phone_port,
                'phone_port_type' => $record->phone_port_type,
                'has_printer' => (bool) $record->has_printer,
                'printer_type' => $record->printer_type,
                'printer_port' => $record->printer_port,
                'entered_by' => $record->entered_by,
                'created_at' => $record->created_at?->format('Y-m-d H:i'),
                'can_edit' => $canEdit,
                'can_delete' => $canDelete,
            ];
        });

        return response()->json(['data' => $data]);
    }
}
