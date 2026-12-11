@extends('layouts.master', 
[
    'title' => "Activity Log", 
    'breadcrumbTitle' => "Activity Log", 
    'breadcrumbRoute' => "",
    'breadcrumbHeader' => "Activity Log", 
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
                    </div>
                    <div class="card-body pt-0">
                        <div class="container">
                            <div class="table-responsive">
                                <table class="table table-striped border rounded gy-5 gs-7" id="table-log">
                                    <thead>
                                        <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                            <th class="text-center">#</th>
                                            <th class="text-center">Role</th>
                                            <th class="text-center">Email</th>
                                            <th class="text-center">Log</th>
                                            <th class="text-center">Event</th>
                                            <th class="text-center">Action At</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                            <div class="modal fade" tabindex="-1" id="modal-previous-data">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h3 class="modal-title">PREVIOUS DATA</h3>

                                            <!--begin::Close-->
                                            <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
                                                <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                                            </div>
                                            <!--end::Close-->
                                        </div>

                                        <div class="modal-body">
                                            <div class="table-responsive">
                                                <table class="table table-hover table-vcenter table-sm" id="list-previous-data">
                                                </table>
                                            </div>
                                        </div>
                                    </div>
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

@push('script')
<script type="text/javascript">
    
    $(document).ready(function() {
        table_reward_claim()
    });

    function table_reward_claim() {
        $('#table-log').DataTable({
            "destroy": true,
            "processing": true,
            "serverSide": true,
            "language": {
                "paginate": {
                    "next": "<i class='fa fa-angle-right'>",
                    "previous": "<i class='fa fa-angle-left'>"
                },
            },
            "ajax": {
                "url": "{{route('admins.activity-log.index')}}",
            },
            "columns": [{
                    "data": null,
                    "sortable": false,
                    "searchable": false,
                    render: function(data, type, row, meta) {
                        return meta.row + meta.settings._iDisplayStart + 1;
                    }
                },
                {"data": "role"},
                {"data": "email"},
                {"data": "description"},
                {"data": "event"},
                {"data": "created_at"}
            ]

        });
    }


    function see_previous_data(id) {
        $.ajax({
            url: "{{url('admins/activity-log/previous-data')}}/" + id,
            method: 'get',
            dataType: 'html',
            success: function(data) {
                console.log(data);
                $('#list-previous-data').html(data);
                $('#modal-previous-data').modal('show');
            }
        });
    }
</script>
@endpush