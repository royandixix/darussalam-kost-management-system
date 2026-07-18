<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ReportDataService;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class OfficeReportController extends Controller
{
    public function excel(
        Request $request,
        string $type,
        ReportDataService $reports,
    ): Response {
        $report = $reports->get($type, $request);
        $report['rows'] = $this->protectSpreadsheetRows($report['rows']);

        return response()
            ->view('exports.office-report', [
                ...$report,
                'generatedAt' => now(),
                'format' => 'excel',
            ])
            ->header('Content-Type', 'application/vnd.ms-excel; charset=UTF-8')
            ->header(
                'Content-Disposition',
                'attachment; filename="' . $report['slug'] . '-' . now()->format('Y-m-d-His') . '.xls"',
            )
            ->header('Cache-Control', 'max-age=0, no-store, no-cache, must-revalidate')
            ->header('Pragma', 'public');
    }

    public function word(
        Request $request,
        string $type,
        ReportDataService $reports,
    ): Response {
        $report = $reports->get($type, $request);

        return response()
            ->view('exports.office-report', [
                ...$report,
                'generatedAt' => now(),
                'format' => 'word',
            ])
            ->header('Content-Type', 'application/msword; charset=UTF-8')
            ->header(
                'Content-Disposition',
                'attachment; filename="' . $report['slug'] . '-' . now()->format('Y-m-d-His') . '.doc"',
            )
            ->header('Cache-Control', 'max-age=0, no-store, no-cache, must-revalidate')
            ->header('Pragma', 'public');
    }

    /**
     * Mencegah nilai teks yang diawali =, +, -, atau @ dieksekusi sebagai formula Excel.
     *
     * @param array<int, array<int, string>> $rows
     * @return array<int, array<int, string>>
     */
    private function protectSpreadsheetRows(array $rows): array
    {
        return array_map(
            fn (array $row): array => array_map(function (string $value): string {
                $value = trim($value);

                return preg_match('/^[=+\-@]/', $value) ? "'" . $value : $value;
            }, $row),
            $rows,
        );
    }
}
