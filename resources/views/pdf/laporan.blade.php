<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #0F172A;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #0F172A;
            padding-bottom: 8px;
            margin-bottom: 16px;
        }

        .header h2 {
            margin: 0;
            font-size: 14px;
        }

        .header p {
            margin: 2px 0 0;
            font-size: 10px;
            color: #475569;
        }

        .meta {
            font-size: 10px;
            margin-bottom: 12px;
        }

        .meta strong {
            display: inline-block;
            min-width: 90px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th {
            background: #F1F5F9;
            padding: 6px 4px;
            text-align: left;
            font-size: 9px;
            border: 1px solid #CBD5E1;
        }

        table.data td {
            padding: 5px 4px;
            font-size: 9px;
            border: 1px solid #E2E8F0;
        }

        table.data tr:nth-child(even) td {
            background: #F8FAFC;
        }

        .text-end {
            text-align: right;
        }

        .total-row td {
            font-weight: bold;
            background: #F1F5F9 !important;
        }

        .footer {
            margin-top: 20px;
            font-size: 9px;
            color: #64748B;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="header">
        <h2>SISTEM INFORMASI PEMBAYARAN MATA KULIAH NON-DPP</h2>
        <p>{{ $judul }}</p>
    </div>

    <div class="meta">
        <strong>Dicetak:</strong> {{ now()->format('d F Y H:i') }}<br>
        @if (request('tahun_akademik_id'))
            <strong>Periode:</strong>
            {{ \App\Models\TahunAkademik::find(request('tahun_akademik_id'))?->tahun ?? '-' }}<br>
        @endif
        @if (request('program_studi_id'))
            <strong>Prodi:</strong> {{ \App\Models\ProgramStudi::find(request('program_studi_id'))?->nama ?? '-' }}<br>
        @endif
    </div>

    <table class="data">
        <thead>
            <tr>
                @foreach ($headings as $h)
                    <th
                        class="{{ str_contains(strtolower($h), 'total') || str_contains(strtolower($h), 'nominal') || str_contains(strtolower($h), 'sisa') || str_contains(strtolower($h), 'dibayar') ? 'text-end' : '' }}">
                        {{ $h }}</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    @foreach ($row as $i => $cell)
                        <td class="{{ isset($numericColumns[$i]) ? 'text-end' : '' }}">{{ $cell }}</td>
                    @endforeach
                </tr>
            @endforeach
            @if (isset($totalRow))
                <tr class="total-row">
                    @foreach ($totalRow as $i => $cell)
                        <td class="{{ isset($numericColumns[$i]) ? 'text-end' : '' }}">{{ $cell }}</td>
                    @endforeach
                </tr>
            @endif
        </tbody>
    </table>

    <div class="footer">
        Laporan ini digenerate otomatis oleh Sistem Informasi Pembayaran Mata Kuliah Non-DPP.
    </div>
</body>

</html>
