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
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Area Setting Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.area-setting.index') }}">Back</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('admins.area-setting.edit', $areaSetting->id) }}">Edit</a>
                        </div>
                    </div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive p-0 px-4">
                            <div class="">
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Kecamatan</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3"><?= $areaSetting->district_id ?></h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Kelurahan</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3"><?= $areaSetting->village_id ?></h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">RT / RW</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3">{{ $areaSetting->rt . " / " . $areaSetting->rw }}</h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Status</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3">
                                            @if ($areaSetting->status == true)
                                                <span class='badge bg-success text-white m-1'>Aktif</span></div>
                                            @else
                                                <span class='badge bg-warning text-white m-1'>Non-Aktif</span></div>
                                            @endif    
                                        </h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Alamat</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3"><?= $areaSetting->address ?></h6>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection