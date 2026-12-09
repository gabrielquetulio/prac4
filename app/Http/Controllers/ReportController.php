<?php

namespace App\Http\Controllers;

use App\Exports\InspectionsExport;
use App\Models\MuralInspection;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ReportController extends Controller
{
    // One place reads the filters, so screen, PDF and Excel match exactly.
    private function filters(Request $request): array
    {
        return [
            'site_type' => in_array($request->query('site_type'), MuralInspection::SITE_TYPES) ? $request->query('site_type') : null,
            'priority' => in_array($request->query('priority'), MuralInspection::PRIORITIES) ? $request->query('priority') : null,
            'mural_code' => $request->query('mural_code') ?: null,
        ];
    }

    private function results(Request $request)
    {
        return MuralInspection::filter($this->filters($request))->get();
    }

    public function index(Request $request)
    {
        return view('reports.index', [
            'inspections' => $this->results($request),
            'filters' => $this->filters($request),
            'muralCodes' => MuralInspection::select('mural_code')->distinct()->orderBy('mural_code')->pluck('mural_code'),
        ]);
    }

    public function exportPdf(Request $request)
    {
        return Pdf::loadView('reports.pdf', [
            'inspections' => $this->results($request),
            'filters' => $this->filters($request),
        ])->setPaper('a4', 'landscape')->download('mural-inspection-report.pdf');
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new InspectionsExport($this->results($request)), 'mural-inspection-report.xlsx');
    }
}