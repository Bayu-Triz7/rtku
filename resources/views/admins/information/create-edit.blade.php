@extends('layouts.master', 
[
    'title' => "Informasi RT $rt", 
    'breadcrumbTitle' => "Informasi RT $rt", 
    'breadcrumbRoute' => route('admins.information.index'),
    'breadcrumbHeader' => "Informasi RT $rt", 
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
                                        {{ request()->routeIs('admins.information.create') ? "Tambah Informasi RT $rt" : "Edit Informasi RT $rt" }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin" action="{{ @$information == null ? route('admins.information.store') : route('admins.information.update', $information->id) }}" method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />
                                    @if (request()->routeIs('admins.information.create')  && auth()->user()->area_setting_id)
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
                                                    <option value="{{ $item->id }}" @selected($item->id == @$information->area_setting_id ? true : false)>{{ "RT. " . $item->rt . " / RW. " . $item->rw . ', ' . Str::limit($item->address, 30, '...') }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    @endif

                                    <div class="fv-row mb-6">
                                        <x-form.image-upload label="Gambar/ Foto" name="thumb" :value="@$information->thumb ?? null"
                                            nullable='1' />
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="title">
                                            <span class="required">Judul Informasi</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Judul Informasi"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="title" placeholder="Masukkan Judul Informasi" name="title" value="{{ @$information->title ?? old('title') }}" required />
                                    </div>

                                    <div class="fv-row mb-7">
                                        <label class="fs-6 fw-bold form-label" for="description">
                                            <span class="required">Deskripsi</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                                title="Masukkan Deskripsi"></i>
                                        </label>
                                        <textarea class="form-control form-control-solid" rows="4" id="description" name="description">{{ @$information->description ?? old('description') }}</textarea>
                                    </div>

                                    <div class="separator mb-6">
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        {{-- <a href="#" onclick="button()">asasa</a> --}}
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
    <script>
        tinymce.init({
            setup: function (editor) {
                editor.on('change', function () {
                    tinymce.triggerSave();
                });
            },
            selector: '#description',
            resize: 'both',
            menubar: false,
            toolbar: ["styleselect | bold italic | alignleft aligncenter alignright alignjustify | undo redo"
            ],
            plugins: "advlist autolink link image lists charmap print preview code autoresize"
        });

        // $(':submit').on('click',function(e){
        //     function button(){
        //         var textareaText = $('#description').val();
        //         textareaText = textareaText.replace(/\r?\n/g, '<br />');
        //         document.getElementById('#description').value = textareaText;
        //     }
        // });
    </script>
@endpush