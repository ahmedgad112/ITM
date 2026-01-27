<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfficeData extends Model
{
    protected $fillable = [
        'building', 'floor', 'office', 'department',
        'employee_name', 'device_type', 'ports_list', 'port_types_list',
        'active_port', 'active_ports_list', 'inactive_ports_list',
        'has_phone', 'phone_port', 'phone_id', 'phone_port_type',
        'has_printer', 'printer_type', 'printer_port',
        'employee_id', 'mac_address', 'entered_by', 'entered_by_username'
    ];
    
    protected $casts = [
        'has_phone' => 'boolean',
        'has_printer' => 'boolean',
        'floor' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
