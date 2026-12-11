@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => route('admins.users.index'),
    'breadcrumbHeader' => "Admin", 
    'breadcrumbPage' => 'Show'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Admin Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.users.index') }}">Back</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('admins.users.edit', $user->id) }}">Edit</a>
                        </div>
                    </div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive p-0 px-4">
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Nama Admin</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3">{{ $user->name }}</h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Email</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3">{{ $user->email }}</h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Role</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3">
                                            @if(!empty($user->getRoleNames()))
                                            @foreach($user->getRoleNames() as $v)
                                            <span class="badge bg-primary mb-2 me-2">{{ $v }}</span>
                                            @endforeach
                                            @endif
                                        </h6>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-md-3 mb-4">
                                        <p class="mb-0 mt-3">Area Admin</p>
                                    </div>
                                    <div class="col-md-1 mb-4">
                                        <p class="mb-0 mt-3">:</p>
                                    </div>
                                    <div class="col-md-8 mb-4">
                                        <h6 class="font-weight-medium mb-0 mt-3">{{ $user->areaSetting ? "RT. " . $user->areaSetting?->rt . " / RW. " . $user->areaSetting?->rw . ", " . $user->areaSetting?->address : "" }}</h6>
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