{{-- Simpan sebagai: resources/views/barrier-assessments/report-pdf.blade.php --}}
<!DOCTYPE html>
<html>

<head>
    <title>{{ $title ?? 'Laporan Barrier Assessment' }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            padding: 4px;
            text-align: left;
            word-wrap: break-word;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        h2,
        p {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>{{ $title ?? 'LAPORAN BARRIER ASSESSMENT' }}</h2>
    <p>Tanggal Cetak: {{ $date ?? date('d/m/Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 25px;">No</th>
                <th>Kategori Barrier</th>
                <th>Barrier Spesifik</th>
                <th>Tipe</th>
                <th>Persentase (%)</th>
                <th>Tgl. Assessment</th>
            </tr>
        </thead>
        <tbody>
            @forelse($assessments as $assessment)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $assessment->barrier_category }}</td>
                <td>{{ $assessment->specific_barrier }}</td>
                <td>{{ $assessment->barrier_type }}</td>
                <td>{{ !is_null($assessment->percentage) ? number_format($assessment->percentage, 2, ',', '.') : '-' }}</td>
                <td>{{ $assessment->assessment_date ? \Carbon\Carbon::parse($assessment->assessment_date)->isoFormat('D MMM YYYY') : '-' }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="6" style="text-align: center;">Tidak ada data untuk ditampilkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>