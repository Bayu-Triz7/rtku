@extends('layouts.master', 
[
    'title' => "Tagihan RT $rt", 
    'breadcrumbTitle' => "Tagihan RT $rt", 
    'breadcrumbRoute' => route('admins.bill.index'),
    'breadcrumbHeader' => "Tagihan RT $rt", 
    'breadcrumbPage' => 'Show'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid justify-content-center" id="kt_post">
            <div id="kt_content_container" class="container-xxl row">
                <div class="card col-xl-6">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Tagihan Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.bill.index') }}">Back</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('admins.bill.edit', $bill->id) }}">Edit</a>
                            @if ($bill->status_close_bill == false)
                            <a data-id="tagihan{{ $bill->id }}" class="btn btn-sm btn-warning btn-tutup-tagihan">TUTUP TAGIHAN BULAN INI</a>
                            <form id="tagihan{{ $bill->id }}" action="{{ route('admins.bill.close_bill', $bill->id) }}" enctype="multipart/form-data" method="POST">
                                @csrf
                            </form>
                            @else 
                            <a data-id="tagihan{{ $bill->id }}" class="btn btn-sm btn-danger btn-cancel-tutup-tagihan">BUKA TAGIHAN INI</a>
                            <form id="tagihan{{ $bill->id }}" action="{{ route('admins.bill.cancel_close_bill', $bill->id) }}" enctype="multipart/form-data" method="POST">
                                @csrf
                            </form>
                            @endif
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            <div class="col-12">
                                <table width=100%>
                                    <tr height="40px">
                                        <td width=30%>Dibuat Oleh</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $bill->users?->name }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Dibuat Tanggal</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ date('l, d F Y H:i', strtotime($bill->created_at)) }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Nama Tagihan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $bill->name }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Tanggal Tagihan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $bill->month_year }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Total Tagihan Masuk</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">Rp. {{ number_format($bill->total_bill) }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Status Tagihan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">
                                                @if ($bill->status_close_bill == true) 
                                                    <div class='justify-content-center'><span class='badge bg-danger text-white m-1'>Tagihan di Tutup</span></div>
                                                @elseif ($bill->status_close_bill == false) 
                                                    <div class='justify-content-center'><span class='badge bg-warning text-white m-1'>Tagihan Tersedia</span></div>
                                                @endif   
                                            </h6>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card col-xl-6">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Jenis Tagihan Detail</h4>
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            <div class="col-12">
                                <table id="table-bill" class="table table-sm table-striped border rounded gy-3 gs-7">
                                    <thead>
                                        <tr class="fw-bolder text-gray-800">
                                            <th class="text-center">#</th>
                                            <th class="text-center">Nama Tagihan</th>
                                            {{-- <th class="text-center">Total Tagihan <br>(*Asli)</th> --}}
                                            <th class="text-center">Total Tagihan</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            $no = 1;
                                            $total_bill_detail = 0;
                                        @endphp
                                        @foreach ($bill->billDetail as $bill_detail)
                                            @php
                                                $total_bill_detail += $bill_detail->price;
                                            @endphp
                                            <tr>
                                                <td>{{ $no++ }}</td>
                                                <td>{{ $bill_detail->billType?->name }}</td>
                                                {{-- <td>{{ number_format($bill_detail->default_price) }}</td> --}}
                                                <td align="right">Rp. {{ number_format($bill_detail->price) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <tfoot>
                                        <tr>
                                            <td colspan="2" class="text-center fw-bolder">Total Tagihan</td>
                                            <td align="right">Rp. {{ number_format($total_bill_detail) }}</td>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- <div class="card col-xl-12" hidden>
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Dana Titipan/ Bayar Separuh Tagihan</h4>
                        </div>
                        <div class="">
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#kt_modal_dana_titipan">+ Tambahkan Dana Titipan</button>

                            <div class="modal fade" tabindex="-1" id="kt_modal_dana_titipan">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 class="modal-title">Dana Titipan/ Bayar Separuh</h3>
                                        </div>
                                        <form action="{{ route('admins.deposit_funds.store') }}" enctype="multipart/form-data" method="POST">
                                            @csrf
                                            <div class="modal-body">
                                                <h4 class="border-bottom">Tagihan Detail</h4>
                                                <div class="row mb-6">
                                                    <div class="col-md-6">
                                                        <h6 class="font-weight-medium text-sm mb-0 mt-4">Nama Warga</h6>
                                                        <input type="text" class="form-control form-control-solid" style="border: 0;" id="name" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="font-weight-medium text-sm mb-0 mt-4">Nomor Rumah</h6>
                                                        <input type="text" class="form-control form-control-solid" style="border: 0;" id="house_number" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="font-weight-medium text-sm mb-0 mt-4">Status Warga</h6>
                                                        <input type="text" class="form-control form-control-solid" style="border: 0;" id="citizen_status" readonly>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6 class="font-weight-medium text-sm mb-0 mt-4">Total Sisa Tagihan</h6>
                                                        <input type="text" class="form-control form-control-solid" style="border: 0;" id="sisa" readonly>
                                                    </div>
                                                </div>
                                                <div class="separator mb-6"></div>
                                                <div class="fv-row mb-6">
                                                    <label class="fs-6 fw-bold form-label" for="folk_bill_id">
                                                        <span class="required">Pilih Data Tagihan yang Belum di Bayarkan</span>
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Data Tagihan yang Belum di Bayarkan"></i>
                                                    </label>
                                                    <select name="folk_bill_id" id="folk_bill_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Data Tagihan yang Belum di Bayarkan">
                                                        <option>Pilih Data Tagihan yang Belum di Bayarkan</option>
                                                        @foreach ($data_folk_bill as $item)
                                                        <option value="{{ $item->id }}">{{ $item->folks?->name . ", No. Rumah " . $item->folks?->house_number }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="fv-row mb-6">
                                                    <label class="fs-6 fw-bold form-label" for="value">
                                                        <span class="required">Total Dana yang Akan di Masukkan</span>
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Total Dana yang Akan di Masukkan"></i>
                                                    </label>
                                                    <input type="text" class="form-control form-control-solid input-money" id="value" placeholder="1,000,000" name="value" value="{{ old('value', 0) }}" required />
                                                </div>

                                                <div class="fv-row mb-7">
                                                    <label class="fs-6 fw-bold form-label" for="description">
                                                        <span class="required">Deskripsi</span>
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                                            title="Masukkan Deskripsi"></i>
                                                    </label>
                                                    <textarea class="form-control form-control-solid" id="description" name="description">{{ old('description') }}</textarea>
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
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            <table id="table-deposit-funds" width="100%" class="table table-sm table-striped border rounded gy-3 gs-7">
                                <thead>
                                    <tr class="fw-bolder text-gray-800">
                                        <th class="text-center">#</th>
                                        <th class="text-center">Nama Warga</th>
                                        <th class="text-center">Nomor Rumah</th>
                                        <th class="text-center">Total Bayar</th>
                                        <th class="text-center">Tanggal Bayar</th>
                                        <th class="text-center" width="30%">Deskripsi</th>
                                        <th class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    </div>
                </div> --}}
                <div class="card col-xl-12">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Daftar Warga dan Tagihan yang harus di Bayar</h4>
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            {{-- <div class="col-12"> --}}
                                <table id="table-folk-bill" class="table table-sm table-striped border rounded gy-3 gs-7">
                                    <thead>
                                        <tr class="fw-bolder text-gray-800">
                                            <th class="text-center" width="2%">#</th>
                                            <th class="text-center" width="18%">Nama Warga &<br>Nomor Rumah</th>
                                            {{-- <th class="text-center" width="20%">Status Pembayaran &<br>Tanggal Pembayaran</th> --}}
                                            <th class="text-center" width="10%">Total Tagihan<br>Bulan Lalu</th>
                                            <th class="text-center" width="30%">Jenis Tagihan</th>
                                            <th class="text-center" width="10%">Sub Total Tagihan<br> Saat Ini</th>
                                            <th class="text-center" width="10%">Total Tagihan &<br> Tanggal diBayar</th>
                                            <th class="text-center" width="20%">Aksi</th>
                                        </tr>
                                    </thead>
                                </table>
                            {{-- </div> --}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- modal --}}
    <div class="modal fade" tabindex="-1" id="kt_modal_update_price">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title"  id="title-pembayaran">Pembayaran</h3>

                    <!--begin::Close-->
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                    <!--end::Close-->
                </div>

                <form action="{{ route('admins.deposit_funds.store') }}"  id="form-update-folk-bill" enctype="multipart/form-data" method="POST">
                    @csrf
                    <input type="text" name="_method" value="POST" id="method_post" hidden>
                    <div class="modal-body">
                        <h4 class="border-bottom">Tagihan Detail</h4>
                        <div class="row mb-6">
                            <div class="col-md-6">
                                <h6 class="font-weight-medium text-sm mb-0 mt-4">Nama Warga</h6>
                                <input type="text" class="form-control form-control-solid" style="border: 0;" id="name" readonly>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-medium text-sm mb-0 mt-4">Nomor Rumah</h6>
                                <input type="text" class="form-control form-control-solid" style="border: 0;" id="house_number" readonly>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-medium text-sm mb-0 mt-4">Status Warga</h6>
                                <input type="text" class="form-control form-control-solid" style="border: 0;" id="citizen_status" readonly>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-medium text-sm mb-0 mt-4">Old Total Tagihan</h6>
                                <input type="text" name="old_bill" class="form-control form-control-solid" style="border: 0;" id="old_bill" readonly>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-medium text-sm mb-0 mt-4">Total Tagihan</h6>
                                <input type="text" name="total_bill" class="form-control form-control-solid" style="border: 0;" id="total_bill" readonly>
                            </div>
                            <div class="col-md-6">
                                <h6 class="font-weight-medium text-sm mb-0 mt-4">Sisa Tagihan kedepan</h6>
                                <input type="text" class="form-control form-control-solid" style="border: 0;" id="sisa" readonly>
                            </div>
                        </div>
                        <div class="separator mb-6"></div>

                        <div class="fv-row mb-6">
                            <label class="fs-6 fw-bold form-label" for="value">
                                <span class="required">Masukkan Nominal Yang Akan di Bayarkan</span>
                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Masukkan Nominal Yang Akan di Bayarkan"></i>
                            </label>
                            <input type="text" class="form-control form-control-solid input-money" id="paid_bill" placeholder="1,000,000" name="paid_bill" value="{{ old('value', 0) }}" required />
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
    {{-- modal share --}}
    <div class="modal fade" tabindex="-1" id="kt_modal_share">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Pilih Media Yang Akan di Bagikan</h3>
                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>
                <div class="modal-body mt-4">
                    <div class="row">
                        <div class="col-2">&nbsp;</div>
                        <div class="col-4 text-center" onclick="whatsapp()" id="whatsapp_share" type="button">
                            <img src="{{ asset('assets/media/images/wa.png') }}" width="70px" height="70px" alt="">
                            <p class="text-center mt-2">WhatsApp</p>
                        </div>
                        <div class="col-4 text-center" onclick="telegram()" id="telegram_share" type="button">
                            <img src="{{ asset('assets/media/images/tele.png') }}" width="70px" height="70px" alt="">
                            <p class="text-center mt-2">Telegram</p>
                        </div>
                        <div class="col-2">&nbsp;</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js')
    <script>
        $(document).ready(() => {
            $('.input-money').mask('000,000,000,000,000', {reverse: true});

            $('#folk_bill_id').on('change', function() {
                console.log(this.value)
                $.ajax({
                    url: "{{ route('admins.deposit_funds.folk_bill') }}",
                    data: {
                        id: this.value
                    },
                    success: function(response) {
                        console.log(response)
                        $('#name').val(response.name)
                        $('#house_number').val(response.house_number)
                        $('#citizen_status').val(response.citizen_status)
                        $('#total_bill').val(response.total_bill)
                        $('#sisa').val(response.sisa)
                        $('#old_bill').val(response.old_bill)
                        $('#email').val(response.email)
                    }
                });
            })

            // var table = $('#table-deposit-funds').DataTable({
            //     destroy: true,
            //     processing: true,
            //     serverSide: true,
            //     responsive: true,
            //     ajax: '{{ url("admins/bill/$bill->id?data=deposit_funds") }}',
            //     language: {
            //         "paginate": {
            //             "next": "<i class='fa fa-angle-right'>",
            //             "previous": "<i class='fa fa-angle-left'>"
            //         },
            //         "loadingRecords": "Loading...",
            //         "processing": "Processing...",
            //     },
            //     columns: [{
            //             "data": null,
            //             "sortable": false,
            //             "searchable": false,
            //             render: function(data, type, row, meta) {
            //                 return meta.row + meta.settings._iDisplayStart + 1;
            //             }
            //         },
            //         { data: 'name', name: 'name' },
            //         { data: 'house_number', name: 'house_number' },
            //         { data: 'value', name: 'value' },
            //         { data: 'created_at', name: 'created_at' },
            //         { data: 'description', name: 'description' },
            //         {
            //             data: 'action',
            //             name: 'action',
            //             orderable: true,
            //             searchable: true,
            //             responsivePriority: -1
            //         },
            //     ]
            // });

            var table_folk_bill = $('#table-folk-bill').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                // responsive: true,
                columnDefs: [
                    {"targets": 2, "className": "dt-right"},
                    {"targets": 4, "className": "dt-right"},
                    {"targets": 5, "className": "dt-right"}
                ],
                ajax: '{{ url("admins/bill/$bill->id?data=folk_bill") }}',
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
                        // "className": 'dt-control ml-2',
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'name', name: 'name' },
                    { data: 'old_bill', name: 'old_bill' },
                    { data: 'bill_detail', name: 'bill_detail' },
                    { data: 'sub_total_bill', name: 'sub_total_bill' },
                    { data: 'paid_bill', name: 'paid_bill' },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: true,
                        searchable: true,
                        responsivePriority: -1
                    },
                ]
            });

            $('#table-folk-bill').on('click', 'td.dt-control', function () {
                var tr = $(this).closest('tr');
                var row = table_folk_bill.row(tr);
                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    var rows = row.data() ?? null
                    console.log(rows)
                        // Open this row
                    if(rows){
                        row.child(
                        '<table class="table table-bordered p-1 text-capitalize">' +
                        '<tr>' +
                            '<th>Nama Tagihan</th>' +
                            '<th>Total Tagihan</th>' +
                        '</tr>' +
                        rows.bill_detail +

                        '</table>'
                        ).show();
                    }
                    tr.addClass('shown');
                }
            })
        });


        $(':submit').on('click',function(e){
            var x = $(".input-money");
            for(var i = 0; i < x.length; i++) {
                var str=x[i].value;
                x[i].value = str.replace(/,(?=\d{3})/g, '');
            }
        })

        $(document).on('click', '.btn-update-payment', function(e) {
            var form = $("#"+$(this).data('id'));
            Swal.fire({
                title: 'Ubah Status Pembayaran',
                text: 'Anda yakin akan mengubah Status Pembayaran Data Ini ??',
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: 'success',
                cancelButtonColor: 'primary',
                confirmButtonText: 'Update Status',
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

        $(document).on('click', '.btn-tutup-tagihan', function(e) {
            var form = $("#"+$(this).data('id'));
            Swal.fire({
                title: 'TUTUP TAGIHAN BULAN INI',
                text: 'Anda yakin akan menutup Tagihan Bulan Ini dan Memasukkannya ke Dalam KAS BESAR ??',
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: 'success',
                cancelButtonColor: 'primary',
                confirmButtonText: 'Tutup Tagihan Bulan Ini',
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

        $(document).on('click', '.btn-cancel-tutup-tagihan', function(e) {
            var form = $("#"+$(this).data('id'));
            Swal.fire({
                title: 'BUKA TAGIHAN INI',
                text: 'Anda yakin akan membuka Tagihan Ini dan Data Yang Sudah Tersimpan ke BUKU BESAR akan terhapus ??',
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: 'success',
                cancelButtonColor: 'primary',
                confirmButtonText: 'Tutup Tagihan Bulan Ini',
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
        
        function update(id){
            $.ajax({
                url: "{{ url('admins/bill/folk_bill')}}/"+id,
                method: 'get',
                type: 'json',
            }).done(function(data) {
                console.log(data)
                $("#method_post").val('PUT');
                $("#form-update-folk-bill").attr('action',"{{'/admins/bill/folk_bill/'}}"+id);
                $("#title-pembayaran").text('Update Tagihan yang di Bayar')
                $('#name').val(data.folks.name);
                $('#house_number').val(data.folks.house_number);
                $('#citizen_status').val(data.folks.citizen_status);
                $('#sisa').val(data.folks.total_bill);
                $('#total_bill').val(data.total_bill);
                $('#paid_bill').val(data.paid_bill);
                $('#old_bill').val(data.old_bill);
                $("#kt_modal_update_price").modal("show")
            });
        }

        function share(id) {
            $.ajax({
                success: function(data) {
                    $('#kt_modal_share').modal('show');
                    document.getElementById('whatsapp_share').setAttribute('onclick', 'whatsapp(' + id + ')');
                    document.getElementById('telegram_share').setAttribute('onclick', 'telegram(' + id + ')');
                }
            });
        }

        function whatsapp(id){
            var form = "{{ url('admins/bill/share_whatsapp') }}/"+id;
            window.open(form, '_blank');
        }
        
        function telegram(id){
            var form = "{{ url('admins/bill/share_telegram') }}/"+id;
            window.open(form, '_blank');
        }
    </script>
@endpush