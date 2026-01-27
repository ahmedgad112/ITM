<?php

namespace App\Http\Controllers;

use App\Models\OfficeData;
use App\Models\Building;
use App\Models\DeviceType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ImportExportController extends Controller
{
    
    public function export(Request $request)
    {
        $query = OfficeData::query();
        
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
        if ($request->filled('from_date')) {
            $query->whereDate('created_at', '>=', $request->from_date);
        }
        if ($request->filled('to_date')) {
            $query->whereDate('created_at', '<=', $request->to_date);
        }
        
        $data = $query->orderBy('created_at', 'desc')->get();
        
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        
        $headers = [
            '#', 'اسم المبني', 'الدور', 'رقم المكتب', 'الإدارة', 'اسم الموظف',
            'نوع الجهاز', 'البورتات', 'أنواع البورتات', 'البورتات النشطة', 'البورتات غير النشطة',
            'هل يوجد تليفون', 'ID التليفون', 'بورت التليفون', 'نوع بورت التليفون',
            'هل يوجد برينتر', 'نوع البرينتر', 'بورت البرينتر',
            'رقم الجهاز', 'Mac Address', 'من أدخل', 'التاريخ'
        ];
        
        $sheet->fromArray($headers, null, 'A1');
        
        $headerStyle = [
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '4472C4']
            ],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
        ];
        
        $sheet->getStyle('A1:V1')->applyFromArray($headerStyle);
        
        $row = 2;
        foreach ($data as $index => $item) {
            $sheet->setCellValue('A' . $row, $index + 1);
            $sheet->setCellValue('B' . $row, $item->building);
            $sheet->setCellValue('C' . $row, $item->floor);
            $sheet->setCellValue('D' . $row, $item->office);
            $sheet->setCellValue('E' . $row, $item->department);
            $sheet->setCellValue('F' . $row, $item->employee_name);
            $sheet->setCellValue('G' . $row, $item->device_type);
            $sheet->setCellValue('H' . $row, $item->ports_list);
            $sheet->setCellValue('I' . $row, $item->port_types_list);
            $sheet->setCellValue('J' . $row, $item->active_ports_list);
            $sheet->setCellValue('K' . $row, $item->inactive_ports_list);
            $sheet->setCellValue('L' . $row, $item->has_phone ? 'نعم' : 'لا');
            $sheet->setCellValue('M' . $row, $item->phone_id);
            $sheet->setCellValue('N' . $row, $item->phone_port);
            $sheet->setCellValue('O' . $row, $item->phone_port_type);
            $sheet->setCellValue('P' . $row, $item->has_printer ? 'نعم' : 'لا');
            $sheet->setCellValue('Q' . $row, $item->printer_type);
            $sheet->setCellValue('R' . $row, $item->printer_port);
            $sheet->setCellValue('S' . $row, $item->employee_id);
            $sheet->setCellValue('T' . $row, $item->mac_address);
            $sheet->setCellValue('U' . $row, $item->entered_by);
            $sheet->setCellValue('V' . $row, $item->created_at->format('Y-m-d H:i:s'));
            $row++;
        }
        
        foreach (range('A', 'V') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }
        
        $writer = new Xlsx($spreadsheet);
        $filename = 'office_data_export_' . date('Y-m-d_His') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $writer->save('php://output');
        exit;
    }
}
