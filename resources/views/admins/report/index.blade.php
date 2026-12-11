@extends('layouts.master', 
[
    'title' => "Laporan Warga RT $rt", 
    'breadcrumbTitle' => "Laporan Warga RT $rt", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Laporan Warga RT $rt", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid justify-content-center mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl row">
                <div class="card mb-3 col-xl-5">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar Kategori Laporan
                            </h1>
                        </div>
                        <div class="">
                            <a type="a" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_create_category">+ Kategori Laporan</a>
                            <div class="modal fade" tabindex="-1" id="kt_modal_create_category">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('admins.report-category.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-header">
                                                <h3 class="modal-title">Tambahkan Kategori Laporan</h3>
                                            </div>
                                            
                                            <div class="modal-body">
                                                @if (request()->routeIs('admins.report.index') && auth()->user()->area_setting_id)
                                                    <input type="hidden" name="created_by" value="{{ auth()->user()?->id }}">
                                                    <input type="hidden" name="area_setting_id" value="{{ auth()->user()->area_setting_id }}">
                                                @elseif (auth()->user()->area_setting_id == null)
                                                    <div class="fv-row mb-6">
                                                        <label class="fs-6 fw-bold form-label" for="area_setting_id">
                                                            <span class="required">Area Admin</span>
                                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Area Admin"></i>
                                                        </label>
                                                        <select name="area_setting_id" id="area_setting_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Area Admin" required>
                                                            <option value="">Pilih Area Admin</option>
                                                            @foreach ($area_setting as $item)
                                                                <option value="{{ $item->id }}">{{ "RT. " . $item->rt . " / RW. " . $item->rw . ', ' . Str::limit($item->address, 30, '...') }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                @endif
                                                
                                                <div class="fv-row mb-6">
                                                    <label class="fs-6 fw-bold form-label" for="name">
                                                        <span class="required">Nama Kategori</span>
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nama Kategori"></i>
                                                    </label>
                                                    <input type="text" class="form-control form-control-solid" id="name" placeholder="Masukkan Nama Kategori" name="name" value="{{ old('name') }}" required />
                                                </div>
                                            </div>
                                            
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                                <button type="submit" class="btn btn-primary">Save changes</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-category" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Nama Kategori</th>
                                        <th class="text-center" width="20%">Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="card mb-3 col-xl-7">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar Laporan Warga RT {{ $rt }}
                            </h1>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-report" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Gambar</th>
                                        <th class="text-center">Nama</th>
                                        <th class="text-center">Kategori</th>
                                        <th class="text-center">Laporan</th>
                                        <th class="text-center">Tanggal Laporan</th>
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
            // kategori laporan
            var table = $('#table-category').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.report.index', 'data=category') }}",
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
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                        responsivePriority: -1
                    },
                ]
            });

            // laporan warga 
            var table = $('#table-report').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.report.index', 'data=report') }}",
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
                    { data: 'image', name: 'image' },
                    { data: 'name', name: 'name' },
                    { data: 'report_category_id', name: 'report_category_id' },
                    { data: 'report', name: 'report' },
                    { data: 'created_at', name: 'created_at' },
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