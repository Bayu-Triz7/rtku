@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => route('admins.permission.index'),
    'breadcrumbHeader' => "Permission", 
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
                                        {{ request()->routeIs('admins.permission.create') ? 'Tambah Permission' : 'Edit Permission' }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin"
                                    action="{{ request()->routeIs('admins.permission.create') ? route('admins.permission.store') : route('admins.permission.update', @$permission->id) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="email">
                                            <span class="required">Nama Permission/ Izin Akses</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nama Permission/ Izin Akses"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="name" placeholder="Masukkan Nama Permission/ Izin Akses" name="name" value="{{ @$permission->name ?? old('name') }}" required />
                                    </div>

                                    <div class="separator mb-6">
                                    </div>
                                    <div class="d-flex justify-content-end">
                                        <a href="{{ route('admins.permission.index') }}">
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
