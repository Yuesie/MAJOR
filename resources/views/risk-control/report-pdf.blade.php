{{-- Simpan sebagai: resources/views/risk-control/report-pdf.blade.php --}}

<!DOCTYPE html>
<html>

<head>
    <title>{{ $title ?? 'Laporan Risk Control' }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            /* Font size diperkecil agar 23 kolom muat */
            font-size: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #333;
            /* Padding diperkecil */
            padding: 3px;
            text-align: left;
            word-wrap: break-word;
            overflow-wrap: break-word;
        }

        th {
            background-color: #f0f0f0;
            font-weight: bold;
        }

        .page-break {
            page-break-after: always;
        }

        h2,
        p {
            text-align: center;
        }
    </style>
</head>

<body>
    <h2>{{ $title ?? 'LAPORAN LENGKAP RISK CONTROL (ACTION PLAN)' }}</h2>
    <p>Tanggal Cetak: {{ $date ?? date('d/m/Y H:i:s') }}</p>

    <table>
        <thead>
            <tr>
                <th style="width: 20px;">No</th>
                <th>MAH ID</th>
                <th>Hazard Category</th>
                <th>Major Accident Hazard</th>
                <th>Cause</th>
                <th>Top Event</th>
                <th>Consequences</th>
                <th>Initial Risk</th>
                <th>Residual Risk</th>
                <th>Action Plan</th>
                <th>Action Progress</th>
                <th>Location</th>
                <th>Plan Complete Date</th>
                <th style="width: 20px;">Eng</th>
                <th style="width: 20px;">Proc</th>
                <th style="width: 20px;">Cons</th>
                <th style="width: 20px;">Comm</th>
                <th>Persentase</th>
                <th>Actual Complete Date</th>
                <th>Action Status</th>

                {{-- (BARU) Kolom ditambahkan di sini --}}
                <th>Overall Status MAH</th>

                <th>Final Risk</th>
                <th>Referensi Sudi</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop data gabungan --}}
            @forelse($risk_controls as $control)
            <tr>
                <td>{{ $loop->iteration }}</td>
                {{-- Data dari MAH Register --}}
                <td>{{ $control->mahRegister->mah_id ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->hazard_category ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->major_accident_hazard ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->cause ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->top_event ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->consequences ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->initial_risk ?? 'N/A' }}</td>
                <td>{{ $control->mahRegister->residual_risk ?? 'N/A' }}</td>

                {{-- Data dari Risk Control --}}
                <td>{{ $control->action_plan }}</td>
                <td>{{ $control->action_progress }}</td>
                <td>{{ $control->location }}</td>
                <td>{{ $control->plan_complete_date ? \Carbon\Carbon::parse($control->plan_complete_date)->isoFormat('D MMM YYYY') : '-' }}</td>

                {{-- Data Boolean (Eng, Proc, Cons, Comm) --}}
                <td>{{ $control->eng ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $control->proc ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $control->cons ? 'Ya' : 'Tidak' }}</td>
                <td>{{ $control->comm ? 'Ya' : 'Tidak' }}</td>

                <td>{{ $control->persentase }}</td>
                <td>{{ $control->actual_complete_date ? \Carbon\Carbon::parse($control->actual_complete_date)->isoFormat('D MMM YYYY') : '-' }}</td>
                <td>{{ $control->action_status }}</td>

                {{-- (BARU) Kolom ditambahkan di sini --}}
                <td>{{ $control->mahRegister->overall_status ?? 'N/A' }}</td>

                {{-- Data Final Risk (dari MAH Register) --}}
                <td>{{ $control->mahRegister->final_risk ?? 'N/A' }}</td>
                {{-- Data Referensi Sudi (dari MAH Register) --}}
                <td>{{ $control->mahRegister->referensi_sudi ?? 'N/A' }}</td>
            </tr>
            @empty
            <tr>
                {{-- (UPDATE) Colspan disesuaikan menjadi 23 --}}
                <td colspan="23" style="text-align: center;">Tidak ada data untuk ditampilkan.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>