<!DOCTYPE html>
<html lang="id"
    @if ($format === 'word')
        xmlns:o="urn:schemas-microsoft-com:office:office"
        xmlns:w="urn:schemas-microsoft-com:office:word"
    @else
        xmlns:o="urn:schemas-microsoft-com:office:office"
        xmlns:x="urn:schemas-microsoft-com:office:excel"
    @endif
>
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">

    <style>
        @page {
            size: A4 landscape;
            margin: 1.2cm;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            font-size: 10pt;
            color: #111827;
        }

        h1 {
            margin: 0 0 4px;
            text-align: center;
            font-size: 17pt;
        }

        .institution {
            margin-bottom: 3px;
            text-align: center;
            font-size: 11pt;
            font-weight: bold;
        }

        .generated {
            margin-bottom: 16px;
            text-align: center;
            font-size: 9pt;
            color: #4b5563;
        }

        .summary {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 14px;
        }

        .summary td {
            border: 1px solid #9ca3af;
            padding: 7px;
            text-align: center;
            background: #f3f4f6;
        }

        .summary-label {
            display: block;
            font-size: 8pt;
            color: #4b5563;
        }

        .summary-value {
            display: block;
            margin-top: 3px;
            font-size: 12pt;
            font-weight: bold;
        }

        .report-table {
            width: 100%;
            border-collapse: collapse;
        }

        .report-table th,
        .report-table td {
            border: 1px solid #6b7280;
            padding: 5px;
            vertical-align: top;
            mso-number-format: "\@";
        }

        .report-table th {
            text-align: center;
            font-weight: bold;
            background: #dbeafe;
        }

        .empty {
            padding: 24px;
            border: 1px solid #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="institution">KOSAN DARUSSALAM</div>
    <h1>{{ $title }}</h1>
    <div class="generated">
        Data terhubung langsung dari sistem · Dibuat {{ $generatedAt->format('d/m/Y H:i') }}
    </div>

    <table class="summary">
        <tr>
            @foreach ($summary as $label => $value)
                <td>
                    <span class="summary-label">{{ $label }}</span>
                    <span class="summary-value">{{ $value }}</span>
                </td>
            @endforeach
        </tr>
    </table>

    @if (empty($rows))
        <div class="empty">Belum terdapat data pada laporan ini.</div>
    @else
        <table class="report-table">
            <thead>
                <tr>
                    @foreach ($headers as $header)
                        <th>{{ $header }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach ($rows as $row)
                    <tr>
                        @foreach ($row as $cell)
                            <td>{{ $cell }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
