@extends('layouts.master', 
[
    'title' => "Tagihan RT $rt", 
    'breadcrumbTitle' => "Tagihan RT $rt", 
    'breadcrumbRoute' => route('admins.bill.index'),
    'breadcrumbHeader' => "Tagihan RT $rt", 
    'breadcrumbPage' => 'Create-Edit Form'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-fluid">
                <div class="row g-7">
                    <div class="col-xl-12">
                        <div class="card card-flush h-lg-100" id="kt_contacts_main">
                            <div class="card-header pt-7" id="kt_chat_contacts_header">
                                <div class="card-title">
                                    <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">
                                        {{ request()->routeIs('admins.bill.create') ? "Tambah Tagihan RT $rt" : "Edit Tagihan RT $rt" }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin" action="{{ @$bill == null ? route('admins.bill.store') : route('admins.bill.update', $bill->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />
                                    @if (request()->routeIs('admins.bill.create') && auth()->user()->area_setting_id)
                                        <input type="hidden" name="area_setting_id" value="{{ auth()->user()?->area_setting_id }}">
                                        <input type="hidden" name="created_by" value="{{ auth()->user()?->id }}">
                                    @elseif (auth()->user()->area_setting_id == null)
                                        <input type="hidden" name="created_by" value="{{ auth()->user()?->id }}">
                                        <div class="fv-row mb-6">
                                            <label class="fs-6 fw-bold form-label" for="area_setting_id">
                                                <span class="required">Area Admin</span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Area Admin"></i>
                                            </label>
                                            <select name="area_setting_id" id="area_setting_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Area Admin" required>
                                                <option value="">Pilih Area Admin</option>
                                                @foreach ($area_setting as $item)
                                                    <option value="{{ $item->id }}" @selected($item->id == @$bill->area_setting_id ? true : false)>{{ "RT. " . $item->rt . " / RW. " . $item->rw . ', ' . Str::limit($item->address, 30, '...') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="name">
                                            <span class="required">Judul Tagihan</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Judul Tagihan"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="name" placeholder="Masukkan Judul Tagihan" name="name" value="{{ @$bill->name ?? old('name') }}" required />
                                    </div>
                                    
                                    <div class="fv-row mb-7" data-provide="month_year">
                                        <label class="fs-6 fw-bold form-label" for="month_year">
                                            <span class="required">Tagihan Bulan dan Tahun</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Bulan dan Tahun Tagihan"></i>
                                        </label>
                                        <input type='text' class="form-control form-control-solid" id="month_year" placeholder="Pilih Bulan dan Tahun Tagihan" name="month_year" value="{{ @$bill->month_year ?? old('month_year', date('F Y', strtotime('now'))) }}" required />
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="total_bill">
                                            <span class="required">Total Tagihan (*Rupiah)</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Total Tagihan"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid input-money" id="total_bill" placeholder="Masukkan Total Tagihan" name="total_bill" value="{{ @$bill->total_bill ?? old('total_bill', 0) }}" required readonly />
                                    </div>
                                                                        
                                    <div class="separator mb-6">
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ url()->previous() }}">
                                            <button type="button" data-kt-contacts-type="cancel" class="btn btn-sm btn-secondary me-3">Batal</button>
                                        </a>
                                        <button type="submit" data-kt-contacts-type="submit"
                                            class="btn btn-sm btn-primary">
                                            <span class="indicator-label">Simpan</span>
                                            <span class="indicator-progress">Mohon Tunggu...
                                                <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('js') 
    <link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
    <script>
        $(document).ready(() => {
            $("#month_year").datepicker({
                changeMonth: true,
                changeYear: true,
                showButtonPanel: true,
                dateFormat: 'MM yy',
                onClose: function(dateText, inst) {
                    var month = $("#ui-datepicker-div .ui-datepicker-month :selected").val();
                    var year = $("#ui-datepicker-div .ui-datepicker-year :selected").val();
                    $(this).datepicker('setDate', new Date(year, month, 1));
                }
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
    </script>
@endpush