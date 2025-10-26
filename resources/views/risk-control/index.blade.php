@extends('adminlte::page')

@section('title', 'Daftar Risk Control')

@section('plugins.Datatables', true)

@section('content_header')
<h1>Daftar Risk Control (Action Plan)</h1>
@stop

@section('content')
@if (session('status'))
<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
    {{ session('status') }}
</div>
@endif

<div class="card card-danger">
    <div class="card-header">
        <h3 class="card-title">Tabel Data Risk Control</h3>
        <a href="{{ route('risk-control.print-pdf') }}" class="btn btn-info btn-sm float-right" style="margin-right: 5px;">
            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
        </a>
        <a href="{{ route('risk-control.create') }}" class="btn btn-secondary btn-sm float-right" style="margin-right: 10px;">
            <i class="fas fa-plus mr-1"></i> Tambah Baru
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table id="risk_control_table" class="table table-bordered table-striped">
                {{-- THEAD LENGKAP DENGAN 24 KOLOM --}}
                <thead>
                    <tr>
                        <th style="width: 10px">No</th> {{-- 0 --}}
                        <th>MAH ID</th> {{-- 1 --}}
                        <th>Overall Status MAH</th> {{-- 2 --}}
                        <th>Hazard Category</th> {{-- 3 --}}
                        <th>Major Accident Hazard</th> {{-- 4 --}}
                        <th>Cause</th> {{-- 5 --}}
                        <th>Top Event</th> {{-- 6 --}}
                        <th>Consequences</th> {{-- 7 --}}
                        <th>Initial Risk</th> {{-- 8 --}}
                        <th>Residual Risk</th> {{-- 9 --}}
                        <th>Action Plan</th> {{-- 10 --}}
                        <th>Action Progress</th> {{-- 11 --}}
                        <th>Location</th> {{-- 12 --}}
                        <th>Plan Complete Date</th> {{-- 13 --}}
                        <th style="width: 30px">Eng</th> {{-- 14 --}}
                        <th style="width: 30px">Proc</th> {{-- 15 --}}
                        <th style="width: 30px">Cons</th> {{-- 16 --}}
                        <th style="width: 30px">Comm</th> {{-- 17 --}}
                        <th>Persentase</th> {{-- 18 --}}
                        <th>Actual Complete Date</th> {{-- 19 --}}
                        <th>Action Status</th> {{-- 20 --}}
                        <th>Final Risk</th> {{-- 21 --}}
                        <th>Referensi Sudi</th> {{-- 22 --}}
                        <th style="width: 100px">Aksi</th> {{-- 23 --}}
                    </tr>
                </thead>

                {{-- TBODY LENGKAP DENGAN 24 KOLOM --}}
                <tbody>
                    @foreach($risk_controls as $control)
                    <tr>
                        <td>{{ $loop->iteration }}</td> {{-- 0 --}}
                        <td>{{ $control->mahRegister->mah_id ?? 'N/A' }}</td> {{-- 1 --}}

                        {{-- Status MAH (Sesuai Gambar) --}}
                        <td> {{-- 2 --}}
                            @if($control->mahRegister->overall_status == 'CLOSE')
                            <span class="badge badge-success">CLOSE</span>
                            @elseif($control->mahRegister->overall_status == 'OPEN')
                            <span class="badge badge-danger">OPEN</span>
                            @else
                            <span class="badge badge-warning">ON PROGRESS</span>
                            @endif
                        </td>

                        {{-- Data Tersembunyi --}}
                        <td>{{ $control->mahRegister->hazard_category ?? 'N/A' }}</td> {{-- 3 --}}
                        <td>{{ $control->mahRegister->major_accident_hazard ?? 'N/A' }}</td> {{-- 4 --}}
                        <td>{{ $control->mahRegister->cause ?? 'N/A' }}</td> {{-- 5 --}}
                        <td>{{ $control->mahRegister->top_event ?? 'N/A' }}</td> {{-- 6 --}}
                        <td>{{ $control->mahRegister->consequences ?? 'N/A' }}</td> {{-- 7 --}}
                        <td>{{ $control->mahRegister->initial_risk ?? 'N/A' }}</td> {{-- 8 --}}
                        <td>{{ $control->mahRegister->residual_risk ?? 'N/A' }}</td> {{-- 9 --}}

                        {{-- Data Sesuai Gambar --}}
                        <td>{{ $control->action_plan }}</td> {{-- 10 --}}
                        <td>{{ $control->action_progress }}</td> {{-- 11 --}}
                        <td>{{ $control->location }}</td> {{-- 12 --}}

                        {{-- Data Tersembunyi --}}
                        <td>{{ $control->plan_complete_date ? \Carbon\Carbon::parse($control->plan_complete_date)->isoFormat('D MMM YYYY') : '-' }}</td> {{-- 13 --}}

                        {{-- Data Sesuai Gambar --}}
                        <td class="text-center"> {{-- 14 --}}
                            @if($control->eng)
                            <span style="display:none;">Ya</span>
                            <i class="fas fa-check-circle text-success"></i>
                            @else
                            <span style="display:none;">Tidak</span>
                            <i class="fas fa-times-circle text-muted"></i>
                            @endif
                        </td>
                        <td class="text-center"> {{-- 15 --}}
                            @if($control->proc)
                            <span style="display:none;">Ya</span>
                            <i class="fas fa-check-circle text-success"></i>
                            @else
                            <span style="display:none;">Tidak</span>
                            <i class="fas fa-times-circle text-muted"></i>
                            @endif
                        </td>
                        <td class="text-center"> {{-- 16 --}}
                            @if($control->cons)
                            <span style="display:none;">Ya</span>
                            <i class="fas fa-check-circle text-success"></i>
                            @else
                            <span style="display:none;">Tidak</span>
                            <i class="fas fa-times-circle text-muted"></i>
                            @endif
                        </td>
                        <td class="text-center"> {{-- 17 --}}
                            @if($control->comm)
                            <span style="display:none;">Ya</span>
                            <i class="fas fa-check-circle text-success"></i>
                            @else
                            <span style="display:none;">Tidak</span>
                            <i class="fas fa-times-circle text-muted"></i>
                            @endif
                        </td>
                        <td>{{ $control->persentase }}</td> {{-- 18 --}}

                        {{-- Data Tersembunyi --}}
                        <td>{{ $control->actual_complete_date ? \Carbon\Carbon::parse($control->actual_complete_date)->isoFormat('D MMM YYYY') : '-' }}</td> {{-- 19 --}}

                        {{-- Data Sesuai Gambar --}}
                        <td>{{ $control->action_status }}</td> {{-- 20 --}}

                        {{-- Data Tersembunyi --}}
                        <td>{{ $control->mahRegister->final_risk ?? 'N/A' }}</td> {{-- 21 --}}
                        <td>{{ $control->mahRegister->referensi_sudi ?? 'N/A' }}</td> {{-- 22 --}}

                        {{-- Aksi (Sesuai Gambar) --}}
                        <td> {{-- 23 --}}
                            <a href="{{ route('risk-control.edit', $control->id) }}" class="btn btn-xs btn-warning mb-2">
                                <i class="fas fa-fw fa-edit "></i> Edit
                            </a>
                            <form action="{{ route('risk-control.destroy', $control->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                                @csrf
                                @method('DELETE')
                                <button type.submit" class="btn btn-xs btn-danger">
                                    <i class="fas fa-fw fa-trash"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop

@section('js')
<script>
    $(function() {

        var exportTitle = 'Laporan Risk Control (Action Plan)';

        $("#risk_control_table").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,

            // ===================================
            // ==> (INI YANG DIPERBARUI) <==
            // ===================================
            // Kolom yang disembunyikan adalah semua kolom
            // YANG TIDAK ADA di gambar Anda
            "columnDefs": [{
                "targets": [
                    3, // Hazard Category
                    4, // Major Accident Hazard
                    5, // Cause
                    6, // Top Event
                    7, // Consequences
                    8, // Initial Risk
                    9, // Residual Risk
                    13, // Plan Complete Date
                    19, // Actual Complete Date
                    21, // Final Risk
                    22 // Referensi Sudi
                ],
                "visible": false // Sembunyikan
            }],

            // Konfigurasi tombol (sudah benar)
            "buttons": [{
                    extend: 'copy',
                    text: 'Copy',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle
                },
                {
                    extend: 'excel',
                    text: 'Excel',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle
                },
                {
                    extend: 'collection',
                    text: 'PDF',
                    buttons: [{
                            extend: 'pdf',
                            text: 'PDF Portrait',
                            orientation: 'portrait',
                            exportOptions: {
                                columns: ':visible'
                            },
                            title: exportTitle
                        },
                        {
                            extend: 'pdf',
                            text: 'PDF Landscape',
                            orientation: 'landscape',
                            exportOptions: {
                                columns: ':visible'
                            },
                            title: exportTitle
                        }
                    ]
                },
                {
                    extend: 'collection',
                    text: 'Print',
                    buttons: [{
                            extend: 'print',
                            text: 'Print Portrait',
                            orientation: 'portrait',
                            exportOptions: {
                                columns: ':visible'
                            },
                            title: exportTitle
                        },
                        {
                            extend: 'print',
                            text: 'Print Landscape',
                            orientation: 'landscape',
                            exportOptions: {
                                columns: ':visible'
                            },
                            title: exportTitle
                        }
                    ]
                },
                "colvis"
            ]

        }).buttons().container().appendTo('#risk_control_table_wrapper .col-md-6:eq(0)');
    });
</script>
@stop