@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Area Setting", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar Area Setting
                            </h1>
                        </div>
                        <div class="">
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_area-setting"
                                href="{{ route('admins.area-setting.create') }}">+ Area Setting</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-area-setting" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Kecamatan</th>
                                        <th class="text-center">Kelurahan</th>
                                        <th class="text-center">RT/ RW</th>
                                        <th class="text-center">Status</th>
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
            var table = $('#table-area-setting').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.area-setting.index') }}",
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
                    { data: 'district_id', name: 'district_id' },
                    { data: 'village_id', name: 'village_id' },
                    { data: 'rt_rw', name: 'rt_rw' },
                    { data: 'status', name: 'status' },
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