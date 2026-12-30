<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Bukti Pembayaran {{ $pembayaran->no_transaksi }}</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #0F172A;
        }

        .header {
            position: relative;
            text-align: center;
            border-bottom: 2px solid #0F172A;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        .header img {
            position: absolute;
            left: -20px;
            top: -15px;
            width: 75px;
            height: 75px;
            object-fit: contain;
        }

        .header h2 {
            margin: 0;
            font-size: 16px;
        }

        .header p {
            margin: 2px 0 0;
            font-size: 11px;
            color: #475569;
        }

        .title {
            text-align: center;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 16px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table.info td {
            padding: 6px 4px;
            vertical-align: top;
        }

        table.info td.label {
            width: 35%;
            color: #475569;
        }

        .amount {
            background: #F1F5F9;
            padding: 12px;
            text-align: center;
            font-size: 16px;
            font-weight: bold;
            margin: 16px 0;
            border-radius: 6px;
        }

        .status {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
        }

        .status-berhasil {
            background: #DCFCE7;
            color: #166534;
        }

        .status-menunggu {
            background: #FEF3C7;
            color: #92400E;
        }

        .status-ditolak {
            background: #FEE2E2;
            color: #991B1B;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            font-size: 10px;
            color: #64748B;
        }

        .signature {
            margin-top: 50px;
            text-align: right;
        }

        .signature .line {
            display: inline-block;
            border-top: 1px solid #0F172A;
            padding-top: 4px;
            min-width: 180px;
            text-align: center;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('images/logo_fakultas_psi.png') }}" alt="Logo Fakultas Psikologi UNISBA">

        <h2>PEMBAYARAN MATA KULIAH NON-DPP</h2>
        <p>Bukti Pembayaran Resmi</p>
    </div>
    <div class="title">BUKTI PEMBAYARAN</div>

    <table class="info">
        <tr>
            <td class="label">No Transaksi</td>
            <td>: {{ $pembayaran->no_transaksi }}</td>
        </tr>
        <tr>
            <td class="label">Tanggal Pembayaran</td>
            <td>: {{ $pembayaran->tanggal_pembayaran?->format('d F Y') }}</td>
        </tr>
        <tr>
            <td class="label">Nama Mahasiswa</td>
            <td>: {{ $pembayaran->mahasiswa?->nama_lengkap }}</td>
        </tr>
        <tr>
            <td class="label">NPM</td>
            <td>: {{ $pembayaran->mahasiswa?->npm }}</td>
        </tr>
        <tr>
            <td class="label">Program Studi</td>
            <td>: {{ $pembayaran->mahasiswa?->programStudi?->nama ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">No Tagihan</td>
            <td>: {{ $pembayaran->tagihan?->no_tagihan }}</td>
        </tr>
        <tr>
            <td class="label">Mata Kuliah</td>
            <td>: {{ $pembayaran->tagihan?->mataKuliah?->kode }} — {{ $pembayaran->tagihan?->mataKuliah?->nama }}</td>
        </tr>
        <tr>
            <td class="label">Periode</td>
            <td>: {{ $pembayaran->tagihan?->tahunAkademik?->tahun }} {{ $pembayaran->tagihan?->semester?->label() }}
            </td>
        </tr>
        <tr>
            <td class="label">Metode Pembayaran</td>
            <td>: {{ $pembayaran->metode->label() }}</td>
        </tr>
        <tr>
            <td class="label">No Referensi</td>
            <td>: {{ $pembayaran->no_referensi ?? '-' }}</td>
        </tr>
        <tr>
            <td class="label">Status</td>
            <td>: <span
                    class="status {{ match ($pembayaran->status->value) {
                        'berhasil' => 'status-berhasil',
                        'menunggu_verifikasi' => 'status-menunggu',
                        'ditolak' => 'status-ditolak',
                        default => '',
                    } }}">{{ strtoupper($pembayaran->status->label()) }}</span>
            </td>
        </tr>
    </table>

    <div class="amount">
        Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}
    </div>

    @if ($pembayaran->catatan)
        <p><strong>Catatan:</strong> {{ $pembayaran->catatan }}</p>
    @endif

    <div class="signature">
        <div>
            <div>{{ now()->format('d F Y') }}</div>
            <div class="line">Bagian Keuangan</div>
        </div>
    </div>

    <div class="footer">
        Dokumen ini dicetak secara elektronik dari Sistem Informasi Pembayaran Mata Kuliah Non-DPP.
        @if ($pembayaran->status->value !== 'berhasil')
            <br><strong>Catatan: Pembayaran belum diverifikasi. Dokumen ini bukan bukti pembayaran resmi.</strong>
        @endif
    </div>
</body>

</html>
