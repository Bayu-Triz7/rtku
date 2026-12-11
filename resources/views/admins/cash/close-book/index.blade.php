@extends('layouts.master', 
[
    'title' => "Kas RT $rt", 
    'breadcrumbTitle' => "Kas RT $rt", 
    'breadcrumbRoute' => route('admins.cash.index'),
    'breadcrumbHeader' => "Riwayat Buku Besar RT $rt", 
    'breadcrumbPage' => 'Index'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid mb-3" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                @foreach ($datas as $data)
                    <div class="card mb-4">
                        <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                            <div class="card-title">
                                <h1 class="d-flex text-dark fw-bolder fs-3 align-items-center">{{ $data['month'] }}</h1>
                            </div>
                        </div>
                        <div class="card-body">
                            <table width=100%>
                                <tr>
                                    <td class="fw-bolder" width=20%>Saldo Kas Awal</td>
                                    <td width=2%> : </td>
                                    <td>Rp. {{ number_format($data['saldo_awal']) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder" width=20%>Nominal Kas Masuk</td>
                                    <td width=2%> : </td>
                                    <td>Rp. {{ number_format($data['cash_in']) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder" width=20%>Nominal Kas Keluar</td>
                                    <td width=2%> : </td>
                                    <td>Rp. {{ number_format($data['cash_out']) }}</td>
                                </tr>
                                <tr>
                                    <td class="fw-bolder" width=20%>Saldo Kas Akhir</td>
                                    <td width=2%> : </td>
                                    <td>Rp. {{ number_format($data['saldo_akhir']) }}</td>
                                </tr>
                            </table>
                        </div>
                        <div class="row">
                            <div class="card-body col-xl-6 pt-0">
                                <div class="card-header d-flex align-items-center border-0 pt-6">
                                    <div class="card-title">
                                        <h4 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar KAS Masuk
                                        </h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="table-cash-in" class="table table-striped border rounded gy-5 gs-7">
                                        <thead>
                                            <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                                <th class="text-center">#</th>
                                                <th class="text-center">Tanggal Kas</th>
                                                <th class="text-center">Keterangan</th>
                                                <th class="text-center">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $in = 1;
                                            @endphp
                                            @foreach ($data['value_in'] as $item_in)
                                                <tr>
                                                    <td class='py-2'>{{ $in++ }}</td>
                                                    <td class='py-2'>{{ date('d F Y', strtotime($item_in->created_at)) }}</td>
                                                    <td class='py-2'>{{ $item_in->description }}</td>
                                                    <td class='py-2' align="right"><span class='badge bg-success text-white m-1'>+ Rp. {{ number_format($item_in->value) }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="card-body col-xl-6 pt-0">
                                <div class="card-header d-flex align-items-center border-0 pt-6">
                                    <div class="card-title">
                                        <h4 class="d-flex text-dark fw-bolder fs-3 align-items-center">Daftar KAS Keluar
                                        </h4>
                                    </div>
                                </div>
                                <div class="table-responsive">
                                    <table id="table-cash-out" class="table table-striped border rounded gy-5 gs-7">
                                        <thead>
                                            <tr class="fw-bolder fs-6 text-gray-800 px-7">
                                                <th class="text-center">#</th>
                                                <th class="text-center">Tanggal Kas</th>
                                                <th class="text-center">Keterangan</th>
                                                <th class="text-center">Nominal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @php
                                                $out = 1;
                                            @endphp
                                            @foreach ($data['value_out'] as $item_out)
                                                <tr>
                                                    <td class='py-2'>{{ $out++ }}</td>
                                                    <td class='py-2'>{{ date('d F Y', strtotime($item_out->created_at)) }}</td>
                                                    <td class='py-2'>{{ $item_out->description }}</td>
                                                    <td class='py-2' align="right"><span class='badge bg-danger text-white m-1'>+ Rp. {{ number_format($item_out->value) }}</span></td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection