@extends('adminlte::page')

@section('title', 'Daftar MAH Register')

@section('content_header')
<h1>Daftar MAH Register</h1>
@stop

@section('content')
{{-- Ini untuk menampilkan pesan sukses setelah simpan, update, atau delete data --}}
@if (session('status'))
<div class="alert alert-success alert-dismissible">
    <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
    <h5><i class="icon fas fa-check"></i> Berhasil!</h5>
    {{ session('status') }}
</div>
@endif

<div class="card card-danger">
    <div class="card-header">
        <h3 class="card-title">Tabel Data MAH Register</h3>
        <a href="{{ route('mah-register.printPdf') }}" class="btn btn-info btn-sm float-right" style="margin-right: 5px;">
            <i class="fas fa-file-pdf mr-1"></i> Cetak PDF
        </a>
        <a href="{{ route('mah-register.create') }}" class="btn btn-secondary btn-sm float-right" style="margin-right: 10px;">
            <i class="fas fa-plus mr-1"></i> Tambah Baru
        </a>
    </div>
    <div class="card-body">
        <table id="example1" class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th style="width: 10px">No</th>
                    <th>MAH ID</th>
                    <th>Overall Status</th>
                    <th>Hazard Category</th>
                    <th>Major Accident Hazard</th>
                    <th>Cause</th>
                    <th>Top Event</th>
                    <th>Consequences</th>
                    <th>Initial Risk</th>
                    <th>Preventive Barriers</th>
                    <th>Mitigative Barriers</th>
                    <th>Residual Risk</th>
                    <th>Final Risk</th>
                    <th>Rekomendasi</th>
                    <th>Referensi Studi</th>
                    {{-- AKHIR KOLOM TAMBAHAN --}}

                    <th style="width: 120px">Aksi</th>
                </tr>
            </thead>
            <tbody>
                {{-- Kita looping data $registers yang dikirim dari Controller --}}
                @foreach($registers as $register)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $register->mah_id }}</td>
                    <td>
                        @if($register->overall_status == 'CLOSE')
                        <span class="badge badge-success">CLOSE</span>
                        @elseif($register->overall_status == 'OPEN')
                        <span class="badge badge-danger">OPEN</span>
                        @else
                        <span class="badge badge-warning">ON PROGRESS</span>
                        @endif
                    </td>
                    <td>{{ $register->hazard_category }}</td>
                    <td>{{ $register->major_accident_hazard }}</td> {{-- <-- INI YANG TADI KETINGGALAN --}}
                    <td>{{ $register->cause }}</td>
                    <td>{{ $register->top_event }}</td>
                    <td>{{ $register->consequences }}</td>
                    <td>{{ $register->initial_risk }}</td>
                    <td>{{ $register->preventive_barriers }}</td>
                    <td>{{ $register->mitigative_barriers }}</td>
                    <td>{{ $register->residual_risk }}</td>
                    <td>{{ $register->final_risk }}</td>
                    <td>{{ $register->rekomendasi }}</td>
                    <td>{{ $register->referensi_sudi }}</td>
                    <td>
                        {{-- TOMBOL AKSI --}}
                        <a href="{{ route('mah-register.edit', $register->id) }}" class="btn btn-xs btn-warning">
                            <i class="fas fa-fw fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('mah-register.destroy', $register->id) }}" method="POST" class="d-inline"
                            onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-xs btn-danger">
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
@stop

{{-- Ini untuk mengaktifkan plugin DataTables (agar tabel bisa di-search, sorting, dll) --}}
@section('plugins.Datatables', true)

@section('js')
<script>
    $(function() {

        var exportTitle = 'REGISTER MAH INTEGRATED TERMINAL BANJARMASIN';

        $("#example1").DataTable({
            "responsive": true,
            "lengthChange": false,
            "autoWidth": false,

            "columnDefs": [{
                "targets": [8, 9, 10, 11, 12, 13, 14],
                "visible": false
            }],

            "buttons": [{
                    extend: 'copy',
                    text: 'Copy',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle // <-- Ditambahkan
                },
                {
                    extend: 'csv',
                    text: 'CSV',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle // <-- Ditambahkan
                },
                {
                    extend: 'excel',
                    text: 'Excel',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle // <-- Ditambahkan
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
                            title: exportTitle // <-- Ditambahkan
                        },
                        {
                            extend: 'pdf',
                            text: 'PDF Landscape',
                            orientation: 'landscape',
                            exportOptions: {
                                columns: ':visible'
                            },
                            title: exportTitle // <-- Ditambahkan
                        }
                    ]
                },
                {
                    extend: 'print',
                    text: 'Print',
                    exportOptions: {
                        columns: ':visible'
                    },
                    title: exportTitle // <-- Ditambahkan
                },
                "colvis"
            ]
        }).buttons().container().appendTo('#example1_wrapper .col-md-6:eq(0)');
    });
</script>
@stop