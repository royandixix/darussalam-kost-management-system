<?php

namespace App\Filament\Support;

use Filament\Actions\Action;

class ReportExportActions
{
    /**
     * @return array<int, Action>
     */
    public static function make(string $type, bool $includePdf = true): array
    {
        $actions = [];

        if ($includePdf) {
            $actions[] = Action::make('exportPdf')
                ->label('Export PDF')
                ->icon('heroicon-o-document-arrow-down')
                ->color('danger')
                ->url(route('admin.reports.pdf.' . $type))
                ->openUrlInNewTab();
        }

        $actions[] = Action::make('exportExcel')
            ->label('Export Excel')
            ->icon('heroicon-o-table-cells')
            ->color('success')
            ->url(route('admin.reports.office.excel', ['type' => $type]));

        $actions[] = Action::make('exportWord')
            ->label('Export Word')
            ->icon('heroicon-o-document-text')
            ->color('info')
            ->url(route('admin.reports.office.word', ['type' => $type]));

        return $actions;
    }
}
