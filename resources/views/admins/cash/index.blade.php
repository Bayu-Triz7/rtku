@extends('layouts.master', 
[
    'title' => "Kas RT $rt", 
    'breadcrumbTitle' => "Kas RT $rt", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Kas RT $rt", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="row gx-6 gx-xl-9 mb-3">
					<div class="col-lg-12 col-xxl-12">
						<div class="card h-100">
							<div class="card-body row p-9">
								<div class="fs-2hx fw-bold">BUKU BESAR</div>
								<div class="fs-4 fw-semibold text-gray-400 mb-7 col-6">&nbsp;</div>
								<div class="fs-4 fw-semibold text-gray-800 mb-7 col-6">Nama Kas</div>
                                <div class="col-6">
                                    <h1 class="fw-bold text-{{ $total_kas < 0 ? "danger" : "success" }}" style="margin-top:20px; font-size: 50px">Rp. {{ number_format($total_kas) }}</h1>
                                </div>
                                <div class="col-6">
                                    <table class="table table-hover" width="100%">
                                        @foreach ($bill_type as $item)
                                            <tr>
                                                <td class="fw-bold py-0">{{ $item->name }}</td>
                                                <td class="text-end py-0">Rp. {{ number_format($item->total_value) }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
							</div>
						</div>
					</div>
                </div>
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">KAS RT {{ $rt }}
                            </h1>
                        </div>
                        <div class="">
                            <form id="close-book" action="{{ route('admins.cash.close_book') }}" enctype="multipart/form-data" method="POST">
                                @csrf
                            </form>
                            <a data-id="close-book" class="btn btn-sm btn-warning text-dark btn-close-book">TUTUP BUKU BESAR</a>
                            <a type="a" class="btn btn-sm btn-info" href="{{ route('admins.close_book_list') }}">Lihat Riwayat Kas RT {{ $rt }}</a>
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_cash" href="{{ route('admins.cash.create') }}">+ Kas RT {{ $rt }}</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="card-body col-xl-6 pt-0">
                            <div class="card-header d-flex align-items-center border-0 pt-6">
                                <div class="card-title">
                                    <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar KAS Masuk RT {{ $rt }}
                                    </h1>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="table-cash-in" class="table table-striped border rounded gy-5 gs-7">
                                    <thead>
                                        <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                            <th class="text-center">#</th>
                                            <th class="text-center">Tanggal Kas</th>
                                            <th class="text-center">Keterangan</th>
                                            {{-- <th class="text-center">Jenis Kas</th> --}}
                                            <th class="text-center">Nominal</th>
                                            <th class="text-center" width="20%">Aksi</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                        <div class="card-body col-xl-6 pt-0">
                            <div class="card-header d-flex align-items-center border-0 pt-6">
                                <div class="card-title">
                                    <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar KAS Keluar RT {{ $rt }}
                                    </h1>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="table-cash-out" class="table table-striped border rounded gy-5 gs-7">
                                    <thead>
                                        <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                            <th class="text-center">#</th>
                                            <th class="text-center">Tanggal Kas</th>
                                            <th class="text-center">Keterangan</th>
                                            {{-- <th class="text-center">Jenis Kas</th> --}}
                                            <th class="text-center">Nominal</th>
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
    </div>
@endsection
@push('js')
    <script>
        $(document).ready(() => {
            var table = $('#table-cash-in').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.cash.index', 'data=IN') }}",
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
                    { data: 'created_at', name: 'created_at' },
                    { data: 'description', name: 'description' },
                    // { data: 'type_cash', name: 'type_cash' },
                    { data: 'value', name: 'value' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                        responsivePriority: -1
                    },
                ]
            });
            var table = $('#table-cash-out').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.cash.index', 'data=OUT') }}",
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
                    { data: 'created_at', name: 'created_at' },
                    { data: 'description', name: 'description' },
                    // { data: 'type_cash', name: 'type_cash' },
                    { data: 'value', name: 'value' },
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

        $(document).on('click', '.btn-close-book', function(e) {
            var form = $("#"+$(this).data('id'));
            Swal.fire({
                title: 'TUTUP BUKU BESAR BULAN INI',
                text: 'Anda yakin akan Menutup BUKU BESAR Bulan ini ?? Data Yang Sudah Masuk ke TUTUP BUKU BESAR tidak bisa diubah Kembali maupun di Hapus',
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: 'success',
                cancelButtonColor: 'primary',
                confirmButtonText: 'Tutup BUKU BESAR Bulan Ini',
                cancelButtonText: 'Cancel'
            }).then((res) => {
                if(res.isConfirmed){
                    form.submit();
                }else{
                    return false;
                }
            });
            return false;
        });
    </script>
@endpush