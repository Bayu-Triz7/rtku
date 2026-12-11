@extends('layouts.master', 
[
    'title' => "Menu Admin", 
    'breadcrumbTitle' => "Menu Admin", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Admin", 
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
                            <a type="a" class="btn btn-sm btn-primary" id="btn_add_users"
                                href="{{ route('admins.users.create') }}">+ Admin</a>
                        </div>
                    </div>
                    <div class="card-body pt-0">
                        <div class="container">
                            <form action="{{ route('admins.users.index') }}" method="GET">
                              <div class="row px-2">
                                <div class="col-md-6 mb-3 px-2">
                                    <label for="role"><h6> Filter Role</h6></label>
                                    <select name="role" id="role" class="form-select" onchange="this.form.submit();">
                                        @php
                                        $role_search = request()->input('role');
                                        @endphp
                                        <option value="">-- Pilih Admin Berdasarkan Role --</option>
                                        @foreach ($roles as $role)
                                        <option value="{{ $role->id }}" @selected(old('role', $role->id) == $role_search ? true : false)>{{ $role->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6 mb-3 px-2">
                                  <label for="user_search"><h6> Cari Nama</h6></label>
                                  <select name="search" id="user_search" class="form-select form-select-solid" data-control="select2"  onchange="this.form.submit();">
                                  {{-- <select name="search" id="user_search" class="form-select select2" data-control="select2" onchange="this.form.submit();"> --}}
                                    <option value="">Admin Name Search</option>
                                  </select>
                                </div>
                              </div>
                            </form>
                        </div>
                        <div class="table-responsive">
                            <table id="table-users" class="table table-striped border rounded gy-5 gs-7">
                                <thead>
                                    <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                        <th class="text-center" style="width: 5%;"></th>
                                        <th class="text-center">Nama Admin</th>
                                        <th class="text-center">Email</th>
                                        <th class="text-center">Role</th>
                                        <th class="text-center">RT / RW</th>
                                        <th width="20%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                  @foreach ($user as $item)
                                  <tr>
                                      <td class="text-center">{{ $loop->iteration }}</td>
                                      <td class="text-center">{{ $item->name }}</td>
                                      <td class="text-center">{{ $item->email }}</td>
                                      <td class="text-center">
                                        @if(!empty($item->getRoleNames()))
                                        @foreach($item->getRoleNames() as $v)
                                        <span class="badge bg-primary"><?= preg_replace('~((\w+\s){2})~', '$1' . "<br>", $v) ?></span>
                                        @endforeach
                                        @endif
                                      </td>
                                      <td class="text-center">{{ $item->areaSetting ? "RT. " . $item->areaSetting?->rt . " / RW. " . $item->areaSetting?->rw : "" }}</td>
                                      <td class="text-center">
                                        <div class="d-flex gap-2 flex-nowrap">
                                          <x-action.detail action="{{ route('admins.users.show',$item->id) }}" />
                                          {{-- @can('role-edit') --}}
                                            <x-action.edit action="{{ route('admins.users.edit',$item->id) }}" />
                                          {{-- @endcan --}}
                                          {{-- @can('role-delete') --}}
                                            <x-action.method_delete id="{{$item->id}}" action="{{ route('admins.users.destroy', $item->id) }}" />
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

@push('script')
<script type="text/javascript">
$(document).ready(function(){
    $("#user_search").select2({
        minimumInputLength: 2,
        tags: [],
        ajax: {
            url: '{{ route("admins.user.search") }}',
            dataType: 'json',
            type: "GET",
            quietMillis: 50,
            data: function (params) {
                console.log(params.id);
                return {
                _token: CSRF_TOKEN,
                search: params.term // search term
                };
            },
            processResults: function (response) {
                return {
                results: response
                }
            },
            cache: true
        }
    });
});
</script>
@endpush