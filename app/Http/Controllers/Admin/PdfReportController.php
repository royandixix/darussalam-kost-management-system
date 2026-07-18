<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportDataService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PdfReportController extends Controller
{
    public function bookings(Request $request, ReportDataService $reports): Response
    {
        $report = $reports->get('bookings', $request);

        return $this->renderPdf(
            view: 'pdf.reports.bookings',
            data: [
                'title' => $report['title'],
                'records' => $report['records'],
                'generatedAt' => now(),
            ],
            filename: $report['slug'] . '-' . now()->format('Y-m-d-His') . '.pdf',
        );
    }

    public function payments(Request $request, ReportDataService $reports): Response
    {
        $report = $reports->get('payments', $request);

        return $this->renderPdf(
            view: 'pdf.reports.payments',
            data: [
                'title' => $report['title'],
                'records' => $report['records'],
                'totalAmount' => $report['records']->where('status', 'verified')->sum('amount'),
                'generatedAt' => now(),
            ],
            filename: $report['slug'] . '-' . now()->format('Y-m-d-His') . '.pdf',
        );
    }

    public function tenants(Request $request, ReportDataService $reports): Response
    {
        $report = $reports->get('tenants', $request);

        return $this->renderPdf(
            view: 'pdf.reports.tenants',
            data: [
                'title' => $report['title'],
                'records' => $report['records'],
                'generatedAt' => now(),
            ],
            filename: $report['slug'] . '-' . now()->format('Y-m-d-His') . '.pdf',
        );
    }

    public function maintenance(Request $request, ReportDataService $reports): Response
    {
        $report = $reports->get('maintenance', $request);

        return $this->renderPdf(
            view: 'pdf.reports.maintenance',
            data: [
                'title' => $report['title'],
                'records' => $report['records'],
                'generatedAt' => now(),
            ],
            filename: $report['slug'] . '-' . now()->format('Y-m-d-His') . '.pdf',
        );
    }

    public function feedback(Request $request, ReportDataService $reports): Response
    {
        $report = $reports->get('feedback', $request);

        return $this->renderPdf(
            view: 'pdf.reports.feedback',
            data: [
                'title' => $report['title'],
                'records' => $report['records'],
                'averageRating' => round((float) $report['records']->avg('rating'), 2),
                'generatedAt' => now(),
            ],
            filename: $report['slug'] . '-' . now()->format('Y-m-d-His') . '.pdf',
        );
    }

    private function renderPdf(
        string $view,
        array $data,
        string $filename,
        string $orientation = 'landscape',
    ): Response {
        $pdf = Pdf::loadView($view, $data)
            ->setPaper('a4', $orientation)
            ->setOptions([
                'isRemoteEnabled' => true,
                'isHtml5ParserEnabled' => true,
                'defaultFont' => 'DejaVu Sans',
                'isPhpEnabled' => false,
                'dpi' => 120,
            ]);

        return $pdf->stream($filename, [
            'Attachment' => false,
        ]);
    }
}
