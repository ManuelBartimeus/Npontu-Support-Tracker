<?php

namespace App\Exports;

use App\Services\ReportService;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class ReportExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(
        private array $filters,
        private ReportService $reportService
    ) {}

    public function title(): string
    {
        return 'Activity Report';
    }

    public function collection()
    {
        return $this->reportService->buildQuery($this->filters)->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Date',
            'Activity',
            'Category',
            'Priority',
            'Status',
            'Personnel',
            'Department',
            'Email',
            'Remark',
            'Time Recorded',
        ];
    }

    public function map($update): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $update->update_date->format('Y-m-d'),
            $update->activity->title ?? '—',
            $update->activity->category ?? '—',
            ucfirst($update->activity->priority ?? '—'),
            strtoupper($update->status),
            $update->updater->name ?? '—',
            $update->updater->department ?? '—',
            $update->updater->email ?? '—',
            $update->remark,
            $update->created_at->format('H:i:s'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => [
                'font'    => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill'    => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF6366F1'], // indigo
                ],
            ],
        ];
    }
}
