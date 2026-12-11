@extends('layouts.master', 
[
    'title' => "Jenis Tagihan RT $rt", 
    'breadcrumbTitle' => "Jenis Tagihan RT $rt", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Jenis Tagihan RT $rt", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card mb-3">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar Jenis Tagihan RT {{ $rt }}
                            </h1>
                        </div>
                        <div class="">
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_bill" href="{{ route('admins.bill-type.create') }}">+ Jenis Tagihan RT {{ $rt }}</a>
                        </div>
                    </div>
                    @if (!$cek_cash)
                    <div class="alert alert-danger alert-dismissible show fade">
                        <ul>
                            <li>Tagihan Kas Belum Ada, Segera Lakukan Pembuatan Tagihan Kas</li>
                        </ul>
                        {{-- <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button> --}}
                    </div>
                    @endif
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-bill-type" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Nama Tagihan</th>
                                        <th class="text-center">Total Tagihan<br>ke Warga</th>
                                        <th class="text-center">Total Tagihan<br>di Setorkan per Pos<br>(Tagihan x Total Warga)</th>
                                        <th class="text-center">Total Saldo</th>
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
            // Jenis Tagihan RT {{ $rt }}
            var table = $('#table-bill-type').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.bill-type.index') }}",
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
                    { data: 'price', name: 'price' },
                    { data: 'total_bill', name: 'total_bill' },
                    { data: 'total_value', name: 'total_value' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                        responsivePriority: -1
                    },
                ]
            });

            $('.input-money').mask('000,000,000,000,000', {reverse: true});
        })

        $(':submit').on('click',function(e){
            var x = $(".input-money");
            for(var i = 0; i < x.length; i++) {
                var str=x[i].value;
                x[i].value = str.replace(/,(?=\d{3})/g, '');
            }
        })

        function update(id){
            $.ajax({
            url: "{{ url('admins/bill-type')}}/"+id,
            method: 'get',
            type: 'json',
            }).done(function(data) {
                $("#method_post").val('PUT');
                $("#form-update-bill").attr('action',"{{'/admins/bill-type/'}}"+id);
                $("#title-tagihan").text('Edit Jenis Tagihan')
                $('#name').val(data.name);
                $('#price').val(data.price);
                $("#kt_modal_create_bill_type").modal("show")
            });
        }
    </script>
@endpush