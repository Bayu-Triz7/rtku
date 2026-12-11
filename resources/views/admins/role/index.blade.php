@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Role", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                        </div>
                        <div class="">
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_permission"
                                href="{{ route('admins.roles.create') }}">+ Role</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-roles" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center" style="width: 5%;"></th>
                                        <th class="text-center">Nama Role</th>
                                        <th class="text-center">Izin Akses</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($roles as $role)
                                    @php
                                      $rolePermissions = DB::table('permissions')
                                        ->leftJoin("role_has_permissions", "role_has_permissions.permission_id", "=", "permissions.id")
                                        ->where("role_has_permissions.role_id", $role->id)
                                        ->get();
                                    @endphp
                                  <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td class="text-center">{{ $role->name }}</td>
                                    <td class="text-center">
                                      @foreach($rolePermissions as $v)
                                        &nbsp; <span class="badge bg-primary">{{ $v->name }}</span>
                                      @endforeach
                                    </td>
                                      <td class="text-center">
                                        <div class="d-flex gap-2 flex-nowrap">
                                          <x-action.detail action="{{ route('admins.roles.show',$role->id) }}" />
                                          {{-- @can('role-edit') --}}
                                            <x-action.edit action="{{ route('admins.roles.edit',$role->id) }}" />
                                          {{-- @endcan --}}
                                          {{-- @can('role-delete') --}}
                                            <x-action.method_delete id="{{$role->id}}" action="{{ route('admins.roles.destroy', $role->id) }}" />
                                          {{-- @endcan --}}
                                        </div>
                                      </td>
                                  </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection