@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => route('admins.users.index'),
    'breadcrumbHeader' => "Admin", 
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
                                        {{ request()->routeIs('admins.users.create') ? 'Tambah User' : 'Edit User' }}
                                    </h1>
                                </div>
                            </div>
                            <div class="card-body pt-5">
                                <x-alert.alert-validation />
                                <form id="admin"
                                    action="{{ request()->routeIs('admins.users.create') ? route('admins.users.store') : route('admins.users.update', @$user->id) }}"
                                    method="POST" enctype="multipart/form-data">
                                    @csrf
                                    <x-form.put-method />
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="email">
                                            <span class="required">Nama Admin</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Nama Admin"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="name" placeholder="Masukkan Nama Admin" name="name" value="{{ @$user->name ?? old('name') }}" required />
                                    </div>
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="email">
                                            <span class="required">Email</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Email"></i>
                                        </label>
                                        <input type="text" class="form-control form-control-solid" id="email" placeholder="Masukkan Email" name="email" value="{{ @$user->email ?? old('email') }}" required />
                                    </div>

                                    <div class="fv-row mb-6">
                                        <!--begin::Label-->
                                        <label class="fs-6 fw-bold form-label" for="name">
                                            <span class="required">Role User</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip"
                                                title="Masukkan Role User"></i>
                                        </label>
                                        <select class="form-select  form-select-solid" id="role" name="roles[]" size="5">
                                            @foreach ($roles as $key => $item)
                                            <option value="{{ $item->id }}" @selected(@$userRole > 0 ? (in_array($item->id, $userRole) ? true : false) : '') >{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="area_setting_id">
                                            <span class="required">Area Admin</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Pilih Area Admin"></i>
                                        </label>
                                        <select name="area_setting_id" class="form-select form-select-solid" data-control="select2" data-placeholder="Pilih Area Admin" required>
                                            <option value="">Pilih Area Admin</option>
                                            @foreach ($area_setting as $item)
                                                <option value="{{ $item->id }}" @selected($item->id == @$user->area_setting_id ? true : false)>{{ "RT. " . $item->rt . " / RW. " . $item->rw . ', ' . Str::limit($item->address, 30, '...') }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    @if (@$user->id)
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="current_password">
                                            <span class="required">Password Lama</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan current_password"></i>
                                        </label>
                                        <input type="password" class="form-control form-control-solid" id="current_password" placeholder="Masukkan Password Lama" name="current_password" />
                                    </div>
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="password">
                                            <span class="required"> Password Baru</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan password"></i>
                                        </label>
                                        <input type="password" class="form-control form-control-solid" id="password" placeholder="Masukkan Password" name="password" />
                                    </div>
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="confirm_password">
                                            <span class="required">Tulis Ulang Password </span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Password"></i>
                                        </label>
                                        <input type="password" class="form-control form-control-solid" id="confirm_password" placeholder="Masukkan Password Baru" name="confirm_password" />
                                    </div>

                                    @else
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="password">
                                            <span class="required"> Password Baru</span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan password"></i>
                                        </label>
                                        <input type="password" class="form-control form-control-solid" id="password" placeholder="Masukkan Password" name="password" required />
                                    </div>
                                    <div class="fv-row mb-6">
                                        <label class="fs-6 fw-bold form-label" for="confirm_password">
                                            <span class="required">Tulis Ulang Password </span>
                                            <i class="fas fa-exclamation-circle ms-1 fs-7" data-bs-toggle="tooltip" title="Masukkan Password"></i>
                                        </label>
                                        <input type="password" class="form-control form-control-solid" id="confirm_password" placeholder="Masukkan Password Baru" name="confirm_password" required />
                                    </div>
                                    @endif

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
