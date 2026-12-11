@extends('layouts.master', 
[
    'title' => "Dashboard", 
    'breadcrumbTitle' => "Dashboard", 
    'breadcrumbRoute' => route('admins.dashboard'),
    'breadcrumbHeader' => "Dashboard", 
    'breadcrumbPage' => 'index'
])

@push('css')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.3.1/dist/leaflet.css"
        integrity="sha512-Rksm5RenBEKSKFjgI3a41vrjkw4EVPlJ3+OiI65vTjIdo9brlAacEuKOiQ5OFh7cOI1bkDwLqdLw3Zg0cRJAAQ=="
        crossorigin="" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.3.0/dist/MarkerCluster.Default.css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/css/select2.min.css" rel="stylesheet" />
@endpush
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                {{-- cash --}}
                <div class="row gx-6 gx-xl-9 mb-3">
					<div class="col-lg-12 col-xxl-12">
						<div class="card h-100">
							<div class="card-body row p-9">
								<div class="fs-2hx fw-bold">BUKU BESAR RT {{ $rt }}</div>
								<div class="fs-4 fw-semibold text-gray-400 mb-7 col-6">&nbsp;</div>
								<div class="fs-4 fw-semibold text-gray-800 mb-7 col-6">Nama Kas</div>
                                <div class="col-6">
                                    <h1 class="fw-bold text-{{ $total_kas < 0 ? "danger" : "success" }}" style="margin-top:20px; font-size: 50px">Rp. {{ number_format($total_kas) }}</h1>
                                </div>
                                <div class="col-6">
                                    <table class="table table-hover" width="100%">
                                        @foreach ($bill_type as $item)
                                            <tr>
                                                <td class="fw-bold py-0">{{ $item->name }}</td>
                                                <td class="text-end py-0">Rp. {{ number_format($item->total_value) }}</td>
                                            </tr>
                                        @endforeach
                                    </table>
                                </div>
							</div>
						</div>
					</div>
                </div>
                {{-- data warga --}}
                <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
                    <div class="col-xl-4">
                        <div class="card h-100">
							<div class="card-body row p-9">
                                <div class="fs-2hx fw-bold mb-3">DATA RT {{ $rt }}</div>
                                <div class="folks-count mb-3">
                                    <h1 class="fw-bold text-primary" style="margin-top:20px; font-size: 50px">{{ $folks_count }} Warga</h1>
                                </div>
                                <div class="data-rt">
                                    @foreach ($user_role as $role)
                                        <h4 class="fw-bolder">{{ $role['role'] }}</h4>
                                        <div style="padding-left: 15px">
                                            @foreach ($role['user'] as $user)
                                                <li>{{ $user->name }}</li>
                                            @endforeach
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-8">
                        <div class="card h-100">
							<div class="card-body row p-9">
                                <div class="fs-2hx fw-bold">DATA WARGA RT {{ $rt }}</div>
                                <div class="table-responsive">
                                    <table id="table-folks" class="table table-striped border rounded gy-3 gs-7">
                                        <thead>
                                            <tr class="fw-bolder fs-6 text-gray-800 px-3">
                                                <th class="text-center" style="width: 5%;"></th>
                                                <th class="text-center">Nama Warga</th>
                                                <th class="text-center">Nomor Rumah</th>
                                                <th class="text-center">Status Warga</th>
                                                <th class="text-center">Klasifikasi</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                {{-- data informasi --}}
                <div class="row gy-5 g-xl-10">
                    <div class="col-xl-6 mb-xl-10">
                        <div class="card h-100">
							<div class="card-body row p-9">
                                <div class="fs-2hx fw-bold mb-3">INFORMASI RT {{ $rt }}</div>
                                <div class="table-responsive">
                                    <table id="table-informasi" class="table table-striped border rounded gy-3 gs-7">
                                        <thead>
                                            <tr class="fw-bolder fs-6 text-gray-800 px-3">
                                                <th class="text-center" style="width: 5%;"></th>
                                                <th class="text-center">Gambar</th>
                                                <th class="text-center">Judul</th>
                                                <th class="text-center">Informasi</th>
                                                <th class="text-center">Tanggal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $in = 1;
                                            @endphp
                                            @foreach ($information as $informations)
                                            @php
                                                $image = $informations->thumb ? asset($informations->thumb) : asset('assets/media/images/default-pict.jpg');
                                            @endphp
                                                <tr>
                                                    <td>{{ $in++ }}</td>
                                                    <td><img src="{{ $image }}" width='100px' height='100px' /></td>
                                                    <td>{{ $informations->title }}</td>
                                                    <td><?= $informations->description; ?></td>
                                                    <td>{{ date('d F Y', strtotime($informations->created_at)) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-6 mb-5 mb-xl-10">
                        <div class="card h-100">
							<div class="card-body row p-9">
                                <div class="fs-2hx fw-bold mb-3">LAPORAN RT {{ $rt }}</div>
                                <div class="table-responsive">
                                    <table id="table-users" class="table table-striped border rounded gy-3 gs-7">
                                        <thead>
                                            <tr class="fw-bolder fs-6 text-gray-800 px-3">
                                                <th class="text-center" style="width: 5%;"></th>
                                                <th class="text-center">Gambar</th>
                                                <th class="text-center">Laporan</th>
                                                <th class="text-center">Tanggal Laporan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $r = 1;
                                            @endphp
                                            @foreach ($report as $reports)
                                                @php
                                                    $image = $reports->image ? asset($reports->image) : asset('assets/media/images/default-pict.jpg');
                                                @endphp
                                                <tr>
                                                    <td>{{ $r++ }}</td><td><img src="{{ $image }}" width='100px' height='100px' /></td>
                                                    <td><?= $reports->report; ?></td>
                                                    <td>{{ date('d F Y', strtotime($reports->created_at)) }}</td>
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
        </div>
    </div>
@endsection
@push('js')
    <script src="https://code.highcharts.com/5.0.0/highcharts.js"></script>
    <script src="https://unpkg.com/leaflet@1.3.1/dist/leaflet.js"
        integrity="sha512-/Nsx9X4HebavoBvEBuyp3I7od5tA0UzAxs+j83KgC8PU0kgB4XiK4Lfe4y4cgBtaRJQEIFCW+oC506aPT2L1zw=="
        crossorigin=""></script>
    <script src="https://unpkg.com/leaflet.markercluster@1.3.0/dist/leaflet.markercluster.js"></script>
    <script>
        $(document).ready(() => {
            var table = $('#table-folks').DataTable({
                destroy: true,
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: "{{ route('admins.dashboard') }}",
                language: {
                    "paginate": {
                        "next": "<i class='fa fa-angle-right'>",
                        "previous": "<i class='fa fa-angle-left'>"
                    },
                    "loadingRecords": "Loading...",
                    "processing": "Processing...",
                },
                columns: [{
                        "data": null,
                        "sortable": false,
                        "searchable": false,
                        render: function(data, type, row, meta) {
                            return meta.row + meta.settings._iDisplayStart + 1;
                        }
                    },
                    { data: 'name', name: 'name' },
                    { data: 'house_number', name: 'house_number' },
                    { data: 'citizen_status', name: 'citizen_status' },
                    { data: 'classification', name: 'classification' },
                ]
            });
        })
    </script>
@endpush