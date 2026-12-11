@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => route('admins.area-setting.index'),
    'breadcrumbHeader' => "Area Setting", 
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
                                        {{ request()->routeIs('admins.area-setting.create') ? 'Tambah Area Setting' : 'Edit Area Setting' }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin" action="{{ @$areaSetting == null ? route('admins.area-setting.store') : route('admins.area-setting.update', $areaSetting->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="district_id">
                                            <span class="required">Kecamatan</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Kecamatan"></i>
                                        </label>
                                        <select name="district_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Kecamatan" required>
                                            <option disabled @selected(@$areaSetting ? false : true)>Pilih Kecamatan</option>
                                            @foreach ($district as $item)
                                                <option value="{{ $item['id'] }}" @selected($item['id'] == @$areaSetting->district_id ? true : false)>{{ $item['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="village_id">
                                            <span class="required">kelurahan</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Kelurahan"></i>
                                        </label>
                                        <select name="village_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Kelurahan" required>
                                            <option disabled @selected(@$areaSetting ? false : true)>Pilih Kelurahan</option>
                                            @foreach ($village as $item)
                                                <option value="{{ $item['id'] }}" @selected($item['id'] == @$areaSetting->village_id ? true : false)>{{ $item['name'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="rt">
                                            <span class="required">RT</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan RT"></i>
                                        </label>
                                        <input type="number" class="form-control form-control-solid" id="rt" placeholder="Masukkan RT" name="rt" value="{{ @$areaSetting->rt ?? old('rt') }}" required />
                                    </div>
                                
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="rw">
                                            <span class="required">RW</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan RW"></i>
                                        </label>
                                        <input type="number" class="form-control form-control-solid" id="rw" placeholder="Masukkan RW" name="rw" value="{{ @$areaSetting->rw ?? old('rw') }}" required />
                                    </div>
                                    
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="address">
                                            <span class="required">Alamat</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Alamat"></i>
                                        </label>
                                        <textarea class="form-control form-control-solid" id="address" name="address" rows="5">{{ @$areaSetting->address ?? old('address') }}</textarea>
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="status">
                                            <span class="required">Status</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Alamat"></i>
                                        </label>
                                        <div class="form-check form-check-custom form-check-success form-check-solid mb-2">
                                            <input class="form-check-input" name="status" type="radio" onclick="statusShow()" value="1" @checked(@$areaSetting->status == 1 ? true : false) id="active"/>
                                            <label class="form-check-label" for="active">
                                                Aktif
                                            </label>
                                        </div>
                                        <div class="form-check form-check-custom form-check-danger form-check-solid">
                                            <input class="form-check-input" name="status" type="radio" onclick="statusHide()" value="0" @checked(@$areaSetting->status == 0 ? true : false) id="non-active"  />
                                            <label class="form-check-label" for="non-active">
                                                Non-Aktif
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="fv-row mb-6" 
                                        @if (request()->routeIs('admins.area-setting.create') == true)
                                            style='display:none'
                                        @elseif (@$areaSetting->status == false)
                                            style='display:none'
                                        @endif
                                    id="date">
                                        <label class="fs-6 fw-bold form-label" for="active_date">
                                            <span class="required">Masa Aktif</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan active_date"></i>
                                        </label>
                                        <input type="date" class="form-control form-control-solid" id="active_date" placeholder="Masukkan active_date" name="active_date" value="{{ @$areaSetting->active_date ?? old('active_date') }}" />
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

@push('script')
    <script>
        function statusShow(){
            $('#date').show();
        }
        function statusHide(){
            $('#date').hide();
        }
        
        if($('status').val() == true){
            $('#date').show();
        } else if ($('status').val() == false){
            $('#date').hide();
        }
    </script>
@endpush