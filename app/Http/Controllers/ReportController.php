<?php

namespace App\Http\Controllers;

use App\Services\ReportService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ReportExport;

class ReportController extends Controller
{
    public function __construct(
        private readonly ReportService $reportService
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->only(['start_date', 'end_date', 'user_id', 'activity_id', 'status']);

        // Default to this month if no filters
        if (empty($filters['start_date'])) {
            $filters['start_date'] = now()->startOfMonth()->toDateString();
        }
        if (empty($filters['end_date'])) {
            $filters['end_date'] = now()->toDateString();
        }

        $updates    = $this->reportService->buildQuery($filters)->paginate(20)->withQueryString();
        $allUpdates = $this->reportService->buildQuery($filters)->get(); // for summary
        $summary    = $this->reportService->getSummary($allUpdates);
        $byPersonnel = $this->reportService->groupByPersonnel($allUpdates);

        $users      = $this->reportService->getAllUsers();
        $activities = $this->reportService->getAllActivities();

        return view('reports.index', compact(
            'updates',
            'summary',
            'byPersonnel',
            'users',
            'activities',
            'filters'
        ));
    }

    /**
     * Export report as PDF.
     */
    public function exportPdf(Request $request)
    {
        $filters    = $request->only(['start_date', 'end_date', 'user_id', 'activity_id', 'status']);
        $updates    = $this->reportService->buildQuery($filters)->get();
        $summary    = $this->reportService->getSummary($updates);
        $byPersonnel = $this->reportService->groupByPersonnel($updates);

        $pdf = Pdf::loadView('reports.pdf', compact('updates', 'summary', 'byPersonnel', 'filters'))
            ->setPaper('a4', 'landscape');

        return $pdf->download('activity-report-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Export report as Excel.
     */
    public function exportExcel(Request $request)
    {
        $filters = $request->only(['start_date', 'end_date', 'user_id', 'activity_id', 'status']);

        return Excel::download(
            new ReportExport($filters, $this->reportService),
            'activity-report-' . now()->format('Y-m-d') . '.xlsx'
        );
    }
}
