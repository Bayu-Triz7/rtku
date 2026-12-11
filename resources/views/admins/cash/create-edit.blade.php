@extends('layouts.master', 
[
    'title' => "Kas RT $rt", 
    'breadcrumbTitle' => "Kas RT $rt", 
    'breadcrumbRoute' => route('admins.cash.index'),
    'breadcrumbHeader' => "Kas RT $rt", 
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
                                        {{ request()->routeIs('admins.cash.create') ? "Tambah Kas RT $rt" : "Edit Kas RT $rt" }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin" action="{{ @$cash == null ? route('admins.cash.store') : route('admins.cash.update', $cash->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />
                                    @if (request()->routeIs('admins.cash.create') && auth()->user()->area_setting_id)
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
                                                    <option value="{{ $item->id }}" @selected($item->id == @$cash->area_setting_id ? true : false)>{{ "RT. " . $item->rt . " / RW. " . $item->rw . ', ' . Str::limit($item->address, 30, '...') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                                    
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="type">
                                            <span class="required">Kas</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Tipe Kas "></i>
                                        </label>
                                        <div class="form-check form-check-custom form-check form-check-solid mb-2">
                                            <input class="form-check-input" name="type" type="radio" value="IN" @checked(@$cash->type == "IN" ? true : false) id="in" required />
                                            <label class="form-check-label" for="in">
                                                Uang Masuk/ Kas Masuk
                                            </label>
                                        </div>
                                        <div class="form-check form-check-custom form-check form-check-solid">
                                            <input class="form-check-input" name="type" type="radio" value="OUT" @checked(@$cash->type == "OUT" ? true : false) id="out"  />
                                            <label class="form-check-label" for="out">
                                                Uang Keluar/ Kas Keluar
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="fv-row mb-7">
                                        <label class="fs-6 fw-bold form-label" for="description">
                                            <span class="required">Keterangan Kas</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                                title="Masukkan Keterangan"></i>
                                        </label>
                                        <textarea class="form-control form-control-solid" rows="4" id="description" name="description" required >{{ @$cash->description ?? old('description') }}</textarea>
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="type_cash">
                                            <span class="required">Jenis Kas</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Jenis Kas"></i>
                                        </label>
                                        <div class="form-check form-check-custom form-check form-check-solid mb-2">
                                            <input class="form-check-input" name="type_cash" type="radio" onclick="typeCashHide()" value="KAS" @checked(@$cash->type_cash == "KAS" ? true : false) id="kas" required />
                                            <label class="form-check-label" for="kas">
                                                Kas Besar (*KAS)
                                            </label>
                                        </div>
                                        <div class="form-check form-check-custom form-check form-check-solid">
                                            <input class="form-check-input" name="type_cash" type="radio" onclick="typeCashShow()" value="KAS_KECIL" @checked(@$cash->type_cash == "KAS_KECIL" ? true : false) id="kas_kecil"  />
                                            <label class="form-check-label" for="kas_kecil">
                                                Kas Kecil (*Berbagai Tagihan)
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="fv-row mb-6" style="display: none" id="bill_type_hide_show">
                                        <div id="dynamic_form">
                                            <div class="baru-data">
                                                <div class="row form-group align-items-end justify-content-between mb-3">
                                                    <div class="col-md-7">
                                                        <label class="fs-6 fw-bold form-label" for="bill_type_id">
                                                            <span class="required">Kas Kecil</span>
                                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Kas Kecil"></i>
                                                        </label>
                                                        <select name="bill_type_id[]" id="bill_type_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Kas Kecil">
                                                            <option value="">Pilih Kas Kecil</option>
                                                            @foreach ($bill_type as $item)
                                                                <option value="{{ $item->id }}" @selected($item->id == @$cash->bill_type_id ? true : false)>{{ $item->name . ", Total Kas : " . number_format($item->total_value) }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-3">
                                                        <label class="fs-6 fw-bold form-label" for="nominal">
                                                            <span class="required">Nominal</span>
                                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nominal"></i>
                                                        </label>
                                                        <input type="text" class="form-control form-control-solid input-money" id="value_petty_cash" placeholder="Masukkan Nominal" name="value_petty_cash[]" value="{{ old('value_petty_cash', 0) }}" required />
                                                    </div>
                                                    <div class="button-group col-md-2">
                                                        <button type="button" class="btn btn-success btn-tambah"><i class="fa fa-plus"></i></button>
                                                        <button type="button" class="btn btn-danger btn-hapus" style="display:none;"><i class="fa fa-times"></i></button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="fv-row mb-6" id="value">
                                        <label class="fs-6 fw-bold form-label" for="value">
                                            <span class="required">Total Kas (*Rupiah)</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Total Kas"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid input-money" id="value" placeholder="Masukkan Total Kas" name="value" value="{{ @$cash->value ?? old('value', 0) }}" required />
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
        function typeCashShow(){
            $('#bill_type_hide_show').show();
            $('#value').hide();
        }
        function typeCashHide(){
            $('#bill_type_hide_show').hide();
            $('#value').show();
        }
        
        var typeCash = "{{ @$cash->type_cash }}"; 
        if(typeCash == "KAS_KECIL"){
            $('#bill_type_hide_show').show();
            $('#value').hide();
        } else if (typeCash == "KAS"){
            $('#bill_type_hide_show').hide();
            $('#value').show();
        }
        
        $(document).ready(() => {
            $('.input-money').mask('000,000,000,000,000', {reverse: true});
            
            $('#area_setting_id').on('change', function() {
                let value = this.value;
                $.ajax({
                    url: "{{ url('admins/cash/get_bill_type') }}/"+value,
                    cache: false,
                    success: function(response) {
                        $('#bill_type_id').html(response);
                    },
                    error: function(data) {
                        console.log('error:', data)
                    },
                });
            })
        })

        $(':submit').on('click',function(e){
            var x = $(".input-money");
            for(var i = 0; i < x.length; i++) {
                var str=x[i].value;
                x[i].value = str.replace(/,(?=\d{3})/g, '');
            }
        })

        function addForm(){
            var addrow = '<div class="form-group baru-data row align-items-end mb-3">\
                            <div class="col-md-7">\
                                <label class="fs-6 fw-bold form-label" for="bill_type_id">\
                                    <span class="required">Kas Kecil</span>\
                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Kas Kecil"></i>\
                                </label>\
                                <select name="bill_type_id[]" id="bill_type_id" class="form-select form-select-solid" data-control="select2" data-placeholder="">\
                                    @foreach ($bill_type as $item)\
                                        <option value="{{ $item->id }}" @selected($item->id == @$cash->bill_type_id ? true : false)>{{ $item->name . ", Total Kas : " . number_format($item->total_value) }}</option>\
                                    @endforeach\
                                </select>\
                            </div>\
                            <div class="col-md-3">\
                                <label class="fs-6 fw-bold form-label" for="nominal">\
                                    <span class="required">Nominal</span>\
                                    <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nominal"></i>\
                                </label>\
                                <input type="text" class="form-control form-control-solid input-money" id="value_petty_cash" placeholder="Masukkan Nominal" name="value_petty_cash[]" value="0" required />\
                            </div>\
                            <div class="gap-2 d-flex col-md-2">\
                                <button type="button" class="btn btn-success btn-tambah"><i class="fa fa-plus"></i></button>\
                                <button type="button" class="btn btn-danger btn-hapus"><i class="fa fa-times"></i></button>\
                            </div>\
                        </div>'
            $("#dynamic_form").append(addrow);
            }
                            
            $("#dynamic_form").on("click", ".btn-tambah", function(){
                addForm()
                $(this).css("display","none")     
                var valtes = $(this).parent().find(".btn-hapus").css("display","");
            })

            $("#dynamic_form").on("click", ".btn-hapus", function(){
                $(this).parent().parent('.baru-data').remove();
                var bykrow = $(".baru-data").length;
                if(bykrow==1){
                    $(".btn-hapus").css("display","none")
                    $(".btn-tambah").css("display","");
                }else{
                    $('.baru-data').last().find('.btn-tambah').css("display","");
            }
        });
    </script>
@endpush