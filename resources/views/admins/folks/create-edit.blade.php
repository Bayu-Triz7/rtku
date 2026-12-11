@extends('layouts.master', 
[
    'title' => "Data Warga RT $rt", 
    'breadcrumbTitle' => "Data Warga RT $rt", 
    'breadcrumbRoute' => route('admins.folks.index'),
    'breadcrumbHeader' => "Data Warga RT $rt", 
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
                                        {{ request()->routeIs('admins.folks.create') ? "Tambah Data Warga RT $rt" : "Edit Data Warga RT $rt" }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin" action="{{ @$folk == null ? route('admins.folks.store') : route('admins.folks.update', $folk->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />
                                    @if (request()->routeIs('admins.folks.create') && auth()->user()->area_setting_id)
                                        <input type="hidden" name="area_setting_id" value="{{ auth()->user()?->area_setting_id }}">
                                    @elseif (auth()->user()->area_setting_id == null)
                                        <div class="fv-row mb-6">
                                            <label class="fs-6 fw-bold form-label" for="area_setting_id">
                                                <span class="required">Area Admin</span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Area Admin"></i>
                                            </label>
                                            <select name="area_setting_id" id="area_setting_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Area Admin" required>
                                                <option value="">Pilih Area Admin</option>
                                                @foreach ($area_setting as $item)
                                                    <option value="{{ $item->id }}" @selected($item->id == @$folk->area_setting_id ? true : false)>{{ "RT. " . $item->rt . " / RW. " . $item->rw . ', ' . Str::limit($item->address, 30, '...') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif
                                    <input type="hidden" name='id' value="{{ @$folk->id }}">

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="name">
                                            <span class="required">Nama Warga</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nama Warga"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="name" placeholder="Masukkan Nama Warga" name="name" value="{{ @$folk->name ?? old('name') }}" required />
                                    </div>
                                    
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="type">
                                            <span class="required">Posisi</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Posisi Warga"></i>
                                        </label>
                                        <div class="form-check form-check-custom form-check-solid mb-2">
                                            <input class="form-check-input" name="type" type="radio" value="KEPALA_KELUARGA" onclick="typeShow()" @checked(@$folk->type == "KEPALA_KELUARGA" ? true : false) id="KEPALA_KELUARGA" required/>
                                            <label class="form-check-label" for="KEPALA_KELUARGA">
                                                KEPALA KELUARGA
                                            </label>
                                        </div>
                                        <div class="form-check form-check-custom form-check-solid mb-2">
                                            <input class="form-check-input" name="type" type="radio" value="ANGGOTA_KELUARGA" onclick="typeHide()" @checked(@$folk->type == "ANGGOTA_KELUARGA" ? true : false) id="ANGGOTA_KELUARGA" />
                                            <label class="form-check-label" for="ANGGOTA_KELUARGA">
                                                ANGGOTA KELUARGA
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="gender">
                                            <span class="required">Jenis Kelamin</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Tipe Jenis Kelamin"></i>
                                        </label>
                                        <div class="form-check form-check-custom form-check-solid mb-2">
                                            <input class="form-check-input" name="gender" type="radio" value="LK" @checked(@$folk->gender == "LK" ? true : false) id="laki" required/>
                                            <label class="form-check-label" for="laki">
                                                LAKI - LAKI
                                            </label>
                                        </div>
                                        <div class="form-check form-check-custom form-check-solid">
                                            <input class="form-check-input" name="gender" type="radio" value="PR" @checked(@$folk->gender == "PR" ? true : false) id="perempuan" />
                                            <label class="form-check-label" for="perempuan">
                                                PEREMPUAN
                                            </label>
                                        </div>
                                    </div>
                                                                    
                                    <div class="fv-row row mb-6">
                                        <div class="col-md-6">
                                            <label class="fs-6 fw-bold form-label" for="place_birth">
                                                <span class="required">Tempat Lahir</span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Tempat Lahir Warga"></i>
                                            </label>
                                            <input type="text" class="form-control form-control-solid" id="place_birth" placeholder="Masukkan Tempat Lahir Warga" name="place_birth" value="{{ @$folk->place_birth ?? old('place_birth') }}" required />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fs-6 fw-bold form-label" for="date_birth">
                                                <span class="required">Tangal Lahir</span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Tanggal Lahir Warga"></i>
                                            </label>
                                            <input type="date" class="form-control form-control-solid" id="date_birth" placeholder="Masukkan Tanggal Lahir Warga" name="date_birth" value="{{ @$folk->date_birth ?? old('date_birth') }}" required />
                                        </div>
                                    </div>
                                    
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="classification">
                                            <span class="required">Klasifikasi</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Klasifikasi Warga"></i>
                                        </label>
                                        <select name="classification" id="classification" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Klasifikasi Warga" required>
                                            <option value="">Pilih Klasifikasi Warga</option>
                                            <option value="BALITA" @selected(@$folk->classification == "BALITA" ? true : false)>Balita, Rentang Usia : 1 - 3 Tahun</option>
                                            <option value="ANAK" @selected(@$folk->classification == "ANAK" ? true : false)>Anak - Anak, Rentang Usia : 4 - 12 Tahun</option>
                                            <option value="REMAJA" @selected(@$folk->classification == "REMAJA" ? true : false)>Remaja, Rentang Usia : 13 - 19 Tahun</option>
                                            <option value="DEWASA" @selected(@$folk->classification == "DEWASA" ? true : false)>Dewasa, Rentang Usia : 20 - 64 Tahun</option>
                                            <option value="LANSIA" @selected(@$folk->classification == "LANSIA" ? true : false)>Lansia, Rentang Usia : 65 Tahun Lebih</option>
                                        </select>
                                    </div>
                                    
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="kk">
                                            <span class="required">Nomor KK *(optional)</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nomor KK"></i>
                                        </label>
                                        <input type="number" class="form-control form-control-solid" id="kk" placeholder="Masukkan Nomor KK" name="kk" value="{{ @$folk->kk ?? old('kk') }}" />
                                    </div>
                                
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="nik">
                                            <span class="required">Nomor NIK *(optional)</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nomor NIK"></i>
                                        </label>
                                        <input type="number" class="form-control form-control-solid" id="nik" placeholder="Masukkan Nomor NIK" name="nik" value="{{ @$folk->nik ?? old('nik') }}" />
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="house_number">
                                            <span class="required">Nomor Rumah </span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nomor Rumah"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="house_number" placeholder="Masukkan Nomor Rumah" name="house_number" value="{{ @$folk->house_number ?? old('house_number') }}" required />
                                    </div>

                                    <div class="fv-row row mb-6">
                                        <div class="col-md-6">
                                            <label class="fs-6 fw-bold form-label" for="phone">
                                                <span class="required">Nomor Telepon (*Optional) </span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nomor Telepon"></i>
                                            </label>
                                            <input type="text" class="form-control form-control-solid" id="phone" placeholder="Masukkan Nomor Telepon" name="phone" value="{{ @$folk->phone ?? old('phone') }}" />
                                        </div>
                                        <div class="col-md-6">
                                            <label class="fs-6 fw-bold form-label" for="whatsapp">
                                                <span class="required">Nomor WhatsApp (*Optional) </span>
                                                <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nomor WhatsApp"></i>
                                            </label>
                                            <input type="text" class="form-control form-control-solid" id="whatsapp" placeholder="Masukkan Nomor WhatsApp" name="whatsapp" value="{{ @$folk->whatsapp ?? old('whatsapp') }}" />
                                        </div>
                                    </div>

                                    <div class="fv-row mb-6" id="form-total-bill">
                                        <label class="fs-6 fw-bold form-label" for="total_bill">
                                            <span class="required">Total Sisa Tagihan</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Total Sisa Tagihan"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid input-money" id="total_bill" placeholder="Masukkan Total Sisa Tagihan" name="total_bill" value="{{ @$folk->total_bill ?? old('total_bill', 0) }}" />
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="citizen_status">
                                            <span class="required">Status Warga</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Status Warga"></i>
                                        </label>
                                        <div class="form-check form-check-custom form-check-success form-check-solid mb-2">
                                            <input class="form-check-input" name="citizen_status" type="radio" value="Warga" @checked(@$folk->citizen_status == "Warga" ? true : false) id="Warga" required/>
                                            <label class="form-check-label" for="Warga">
                                                Warga
                                            </label>
                                        </div>
                                        <div class="form-check form-check-custom form-check-danger form-check-solid">
                                            <input class="form-check-input" name="citizen_status" type="radio" value="Non-Warga" @checked(@$folk->citizen_status == "Non-Warga" ? true : false) id="non-warga"  />
                                            <label class="form-check-label" for="non-warga">
                                                Non Warga
                                            </label>
                                        </div>
                                    </div>
                                    
                                    <div class="separator mb-6">
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="password">
                                            <span class="required">Ubah Password Baru (Opsional)</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Default password yaitu berdasarkan tanggal lahir (tanggalbulantahun = 01012000)"></i>
                                        </label>
                                        <input type="password" class="form-control form-control-solid" id="password" placeholder="Default password yaitu berdasarkan tanggal lahir (tanggalbulantahun = 01012000)" name="password" />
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
        function typeShow(){
            $('#form-total-bill').show();
        }
        function typeHide(){
            $('#form-total-bill').hide();
        }
        
        var type = "{{ @$folk->type }}";
        console.log(type)
        if(type == "KEPALA_KELUARGA"){
            $('#form-total-bill').show();
        } else {
            $('#form-total-bill').hide();
        }

        document.addEventListener("wheel", function(event) {
            if (document.activeElement.type === "number") {
                document.activeElement.blur();
            }
        });

        $(document).ready(() => {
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