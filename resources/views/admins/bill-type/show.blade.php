@extends('layouts.master', 
[
    'title' => "Jenis Tagihan RT $rt", 
    'breadcrumbTitle' => "Jenis Tagihan RT $rt", 
    'breadcrumbRoute' => route('admins.bill-type.index'),
    'breadcrumbHeader' => "Jenis Tagihan RT $rt", 
    'breadcrumbPage' => 'Show'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card mb-3">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Jenis Tagihan Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.bill-type.index') }}">Back</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('admins.bill-type.edit', $billType->id) }}">Edit</a>
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            <div class="col-12">
                                <table width=100%>
                                    <tr height="40px">
                                        <td width=30%>Nama Tagihan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $billType->name }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Jumlah Tagihan per Warga</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">Rp. {{ number_format($billType->price) }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Total Tagihan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">Rp. {{ number_format($billType->total_bill) }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Total Saldo</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">Rp. {{ number_format($billType->total_value) }}</h6>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Daftar Warga yang Tidak Mengikuti Tagihan {{ $billType->name }}</h4>
                        </div>
                        <div class="">
                            <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modal-warga-non-tagihan">+ Tambahkan Warga</button>

                            <div class="modal fade" tabindex="-1" id="modal-warga-non-tagihan">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 class="modal-title">Masukkan Nama Warga Yang Tidak Mengikuti Tagihan {{ $billType->name }}</h3>

                                            <!--begin::Close-->
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                                            </div>
                                            <!--end::Close-->
                                        </div>

                                        <form action="{{ route('admins.bill-type.not-follow.store') }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="modal-body">
                                                <input type="hidden" name="bill_type_id" value="{{ $billType->id }}">
                                                <div class="fv-row mb-6">
                                                    <label class="fs-6 fw-bold form-label" for="name">
                                                        <span class="required">Nama Warga</span>
                                                        <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Daftar Warga yang Tidak Mengikuti Jenis Tagihan ini"></i>
                                                    </label>
                                                    <select class="form-select form-select-solid" name="folk_id[]" data-control="select2" data-close-on-select="false" data-placeholder="Select an option" data-allow-clear="true" multiple="multiple" required>
                                                        @foreach ($folks as $folk)
                                                            <option value="{{ $folk->id }}">{{ $folk->name . ", No. " . $folk->house_number . ", Type : " . $folk->getTranslatedTypeAttribute() }}</option>
                                                        @endforeach
                                                    </select>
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
                            <div class="col-12">
                                <form action="{{ route('admins.bill-type.not-follow.destroy') }}" method="POST" enctype="multipart/form-data">
                                    @csrf                                
                                    <table width=100% class="table table-striped border rounded gy-5 gs-7">
                                        <Thead>
                                            <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                                <th width="1px" class="text-center">check<br><input type="checkbox" onchange="checkAll(this)"></th>
                                                <th>#</th>
                                                <th>Nama Warga</th>
                                                <th>Type</th>
                                                <th>Nomor Rumah</th>
                                                <th>No. Telp/ Whatsapp</th>
                                                {{-- <th width="20%">Aksi</th> --}}
                                            </tr>
                                        </Thead>
                                        <tbody>
                                            @if (count($billType->notFollowBillType) > 0)
                                                @php
                                                    $no = 1;
                                                @endphp
                                                @foreach ($billType->notFollowBillType as $item)
                                                <tr>
                                                    <td class="text-center">
                                                        <input type="hidden" name="bill_type_id" value="{{ $billType->id }}">
                                                        <input type="checkbox" name="not_follow_bill_id[]" value="{{ $item->id }}">
                                                    </td>
                                                    <td>{{ $no++ }}</td>
                                                    <td>{{ $item->folks?->name }}</td>
                                                    <td>{{ $item->folks?->getTranslatedTypeAttribute() }}</td>
                                                    <td>{{ $item->folks?->house_number }}</td>
                                                    <td>{{ $item->folks?->telp ? "Telp. ".$item->folks?->telp : "WA. ".$item->folks?->whatsapp }}</td>
                                                    {{-- <td class="text-center">
                                                        <div class="d-flex gap-2 flex-nowrap">
                                                            <x-action.delete id="{{$item->id}}" action="{{ route('admins.bill-type.not-follow.destroy', $item->id) }}" />
                                                        </div>
                                                    </td> --}}
                                                </tr>
                                                @endforeach
                                            @else
                                                <tr>
                                                    <td colspan="6" class="text-center">No data available in table</td>
                                                </tr>
                                            @endif
                                        </tbody>
                                    </table>
                                    @if (count($billType->notFollowBillType) > 0)
                                        <button type="submit" class="btn btn-danger btn-sm btn-block mt-4 ms-4 btn-destroy">Delete</button>
                                    @endif
                                </form>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function checkAll(box) 
        {
            let checkboxes = document.getElementsByTagName('input');
        
            if (box.checked) { // jika checkbox teratar dipilih maka semua tag input juga dipilih
                for (let i = 0; i < checkboxes.length; i++) {
                    if (checkboxes[i].type == 'checkbox') {
                        checkboxes[i].checked = true;
                    }
                }
            } else { // jika checkbox teratas tidak dipilih maka semua tag input juga tidak dipilih
                for (let i = 0; i < checkboxes.length; i++) {
                    if (checkboxes[i].type == 'checkbox') {
                        checkboxes[i].checked = false;
                    }
                }
            }
        }
        $(document).ready(function(){
            $('.btn-destroy').click(function(event) {
                var form =  $(this).closest("form");
                Swal.fire({
					title: 'Hapus Data',
					text: 'Anda yakin akan menghapus data ini ?, data yang telah dihapus tidak dapat dikembalikan',
					icon: "warning",
					showCancelButton: true,
					buttonsStyling: false,
					confirmButtonText: 'Hapus',
					cancelButtonText: 'Batal',
					customClass: {
						confirmButton: "btn fw-bold btn-danger",
						cancelButton: "btn fw-bold btn-active-light-primary"
					}
				}).then((res) => {
					if (res.isConfirmed) {
						form.submit();
						Swal.fire({
							title: 'loading...',
							text: 'Mohon tunggu sebentar',
							icon: 'info',
							showConfirmButton: false,
							allowOutsideClick: false,
							allowEscapeKey: false,
							allowEnterKey: false,
							onBeforeOpen: () => {
								Swal.showLoading()
							},
							timer: 2000,
						})
					} else {
						return false;
					}
				});
				return false;
            });
        })
    </script>
@endpush