@extends('layouts.master', 
[
    'title' => "Kas RT $rt", 
    'breadcrumbTitle' => "Kas RT $rt", 
    'breadcrumbRoute' => route('admins.cash.index'),
    'breadcrumbHeader' => "Kas RT $rt", 
    'breadcrumbPage' => 'Show'
])
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Kas Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.cash.index') }}">Back</a>
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            <div class="col-12">
                                <table width=100%>
                                    <tr height="40px">
                                        <td width=30%>Keterangan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $cash->description }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Jenis Kas</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">
                                                @if ($cash->type_cash == "KAS_BESAR") 
                                                    <?= $cash->getTranslatedtypeAttribute() . "<br>" . $cash->getTranslatedTypeCashAttribute(); ?>
                                                @else
                                                    <?= $cash->getTranslatedtypeAttribute() . "<br>" . $cash->getTranslatedTypeCashAttribute() . " " . $cash->billType?->name; ?>
                                                @endif
                                            </h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        @if ($cash->type_cash == "KAS_KECIL")
                                            <td width=30%>Jenis Tagihan dan Nominal</td>
                                            <td width=3%>:</td>
                                            <td>
                                                @if ($cash->type == "IN")
                                                    <table>
                                                        @foreach ($cash->pettyCashList as $petty)
                                                            <tr>
                                                                <td width=75%><h6 class="font-weight-medium mb-0 mt-0"><li>{{ $petty->billType?->name }}</li></h6></td>
                                                                <td><span class='badge bg-success text-white m-1'>+ Rp. {{ number_format($petty->value) }} </span></div></td>
                                                            </tr>
                                                        @endforeach
                                                    </table>
                                                @else
                                                    <table>
                                                        @foreach ($cash->pettyCashList as $petty)
                                                            <tr>
                                                                <td width=75%><h6 class="font-weight-medium mb-0 mt-0"><li>{{ $petty->billType?->name }}</li></h6></td>
                                                                <td><span class='badge bg-danger text-white m-1'>- Rp. {{ number_format($petty->value) }} </span></div></td>
                                                            </tr>
                                                        @endforeach
                                                    </table>
                                                @endif
                                            </td>
                                        @else   
                                            <td width=30%>Nominal</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">
                                                    @if ($cash->type == "IN")
                                                        <span class='badge bg-success text-white m-1'>+ Rp. {{ number_format($cash->value) }} </span></div>
                                                    @else
                                                        <span class='badge bg-danger text-white m-1'>- Rp. {{ number_format($cash->value) }} </span></div>
                                                    @endif
                                                </h6>
                                            </td>
                                        @endif
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Dibuat Tanggal</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ date('l, d F Y H:i', strtotime($cash->created_at)) }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Dibuat Oleh</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $cash->users?->name }}</h6>
                                        </td>
                                    </tr>
                                    @if ($cash->model_name == "Bill")
                                        <tr height="40px">
                                            <td width=30%>Lihat Halaman Tagihan</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0"><a href="{{ route('admins.bill.show', $cash->model_id) }}" target="_blank">Lihat Tagihan</a></h6>
                                            </td>
                                        </tr>
                                    @endif
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection