@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Permission", 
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
                                href="{{ route('admins.permission.create') }}">+ Izin Akses</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="table-responsive">
                            <table id="table-permission" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center" style="width: 50px;"></th>
                                        <th class="text-center">Nama Izin Akses</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  @foreach ($permission as $item)
                                  <tr>
                                      <td class="text-center">{{ $loop->iteration }}</td>
                                      <td class="text-center">{{ $item->name }}</td>
                                      <td>
                                        <div class="d-flex gap-2 flex-nowrap">
                                          <x-action.detail action="{{ route('admins.permission.show',$item->id) }}" />
                                          {{-- @can('role-edit') --}}
                                            <x-action.edit action="{{ route('admins.permission.edit',$item->id) }}" />
                                          {{-- @endcan --}}
                                          {{-- @can('role-delete') --}}
                                            <x-action.method_delete id="{{$item->id}}" action="{{ route('admins.permission.destroy', $item->id) }}" />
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
