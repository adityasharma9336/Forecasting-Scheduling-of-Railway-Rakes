<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Exports\ScheduleExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index()
    {
        return view('reports.index');
    }

    public function exportExcel()
    {
        return Excel::download(new ScheduleExport, 'railway_schedules.xlsx');
    }

    public function exportPdf()
    {
        $schedules = Schedule::with(['train', 'rake', 'route'])->get();
        $pdf = Pdf::loadView('reports.pdf', compact('schedules'));
        return $pdf->download('railway_report.pdf');
    }
}
