@extends('layouts.master', 
[
    'title' => "Data Warga RT $rt", 
    'breadcrumbTitle' => "Data Warga RT $rt", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Data Warga RT $rt", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar Data Warga RT {{ $rt }} 
                            </h1>
                        </div>
                        <div class="">
                            <a type="a" class="btn btn-sm btn-secondary" href="{{ route('admins.folks.set_password') }}" hidden>Set Password Warga</a>
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_folks" href="{{ route('admins.folks.create') }}">+ Data Warga RT {{ $rt }}</a>
                        </div>
                    </div>
                    <div class="card-header d-flex align-items-center justify-content-between border-0">
                        <div class="col-4">
                            <select class="form-select" aria-label="Default select example" onchange="folks($(this).val())">
                                <option value="folks" selected>Tampilkan Semua Warga</option>
                                <option value="folks_by_id">Tampilkan Berdasarkan No. KK</option>
                            </select>
                        </div>
                    </div>
                    <div class="card-body pt-0" id="select_folks">
                        <div class="table-responsive">
                            <table id="table-folks" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">Tipe</th>
                                        <th class="text-center">Jenis Kelamin</th>
                                        <th class="text-center">Nomor Rumah</th>
                                        <th class="text-center">Status Warga</th>
                                        {{-- <th class="text-center">Nomor Telepon</th>
                                        <th class="text-center">Nomor Whatsapp</th> --}}
                                        <th class="text-center" width="20%">Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                    <div class="card-body pt-0" id="select_folks_by_id" style="display: none">
                        <h4 class="border-bottom mb-1">Total Kepala Keluarga : {{ $count_kepala_keluarga }}</h4>
                        <div class="table-responsive">
                            <table id="table-folks-by-kk" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center" width="1%">#</th>
                                        <th class="text-center" width="10%">No. KK</th>
                                        <th class="text-center" width="10%">No. NIK</th>
                                        <th class="text-center" width="20%">Nama </th>
                                        <th class="text-center" width="24%">Tipe</th>
                                        <th class="text-center" width="10%">Aksi</th>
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
        function folks(value){
            if (value == "folks"){
                $('#select_folks').show();
                $('#select_folks_by_id').hide();
            } else if (value == "folks_by_id"){
                $('#select_folks').hide();
                $('#select_folks_by_id').show();
            }
        }

        $(document).ready(() => {
            var table = $('#table-folks').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.folks.index', 'data=folks') }}",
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
                    { data: 'type', name: 'type' },
                    { data: 'gender', name: 'gender' },
                    { data: 'house_number', name: 'house_number' },
                    { data: 'citizen_status', name: 'citizen_status' },
                    // { data: 'phone', name: 'phone' },
                    // { data: 'whatsapp', name: 'whatsapp' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                        responsivePriority: -1
                    },
                ]
            });

            var table = $('#table-folks-by-kk').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.folks.index', 'data=folks_per_kk') }}",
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
                    { data: 'kk', name: 'kk' },
                    { data: 'nik', name: 'nik' },
                    { data: 'name', name: 'name' },
                    { data: 'type', name: 'type' },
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