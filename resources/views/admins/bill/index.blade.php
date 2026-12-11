@extends('layouts.master', 
[
    'title' => "Tagihan RT $rt", 
    'breadcrumbTitle' => "Tagihan RT $rt", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Tagihan RT $rt", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar Tagihan RT {{ $rt }}
                            </h1>
                        </div>
                        <div class="">
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_bill"
                                href="{{ route('admins.bill.create') }}">+ Tagihan RT {{ $rt }}</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-bill" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Nama Tagihan</th>
                                        <th class="text-center">Total Tagihan Masuk</th>
                                        <th class="text-center">Tanggal Tagihan</th>
                                        {{-- <th class="text-center">Jumlah Tagihan<br>Belum Dibayar</th> --}}
                                        <th class="text-center">Dibuat Oleh</th>
                                        <th class="text-center">Status Tagihan</th>
                                        <th class="text-center" width="20%">Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(() => {
            var table = $('#table-bill').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                columnDefs: [
                    {"targets": 5, "className": "dt-center"}
                ],
                ajax: "{{ route('admins.bill.index') }}",
                language: {
                    "paginate": {
                        "next": "<i class='fa fa-angle-right'>",
                        "previous": "<i class='fa fa-angle-left'>"
                    },
                    "loadingRecords": "Loading...",
                    "processing": "Processing...",
                },
                columns: [{
                        "data": null,
                        "sortable": false,
                        "searchable": false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'name', name: 'name' },
                    { data: 'total_bill', name: 'total_bill' },
                    { data: 'month_year', name: 'month_year' },
                    // { data: 'total_unpaid', name: 'total_unpaid' },
                    { data: 'created_by', name: 'created_by' },
                    { data: 'status_close_bill', name: 'status_close_bill' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                        responsivePriority: -1
                    },
                ]
            });
        })
    </script>
@endpush