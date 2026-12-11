@extends('layouts.master', 
[
    'title' => "Laporan Warga RT $rt", 
    'breadcrumbTitle' => "Laporan Warga RT $rt", 
    'breadcrumbRoute' => route('admins.report.index'),
    'breadcrumbHeader' => "Laporan Warga RT $rt", 
    'breadcrumbPage' => 'Show'
])
@push('style')
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
<link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.css" integrity="sha512-Woz+DqWYJ51bpVk5Fv0yES/edIMXjj3Ynda+KWTIkGoynAMHrqTcDUQltbipuiaD5ymEo9520lyoVOo9jCQOCA==" crossorigin="anonymous" />
<style>
    .product {
        display: flex;
        flex-direction: column;
    }

    @media only screen and (min-width: 768px) {
        .product {
            flex-direction: row;
        }

        .product-images {
            width: 40%;
        }

        .product-description {
            width: 60%;
            margin-left: 36px;
        }
    }

    /* Thumbnails Slider */
    .slider-thumbnails {
        margin-left: -15px;
        margin-right: -15px;
    }

    .slider-thumbnails .slick-slide {
        padding: 15px;
        transition: transform 0.3s ease-out;
    }

    .slider-thumbnails .slick-slide:focus img {
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.6);
    }

    .slider-thumbnails .slick-slide img {
        max-width: 100%;
        border: solid 5px #fff;
        box-sizing: border-box;
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        transition: box-shadow 0.3s ease-out;
        border-radius: 3px;
    }

    /* Main Slider */
    .slider {
        box-shadow: 0 0 5px rgba(0, 0, 0, 0.3);
        border: solid 9px #fff;
        box-sizing: border-box;
        margin-bottom: 15px;
        border-radius: 5px;
    }

    .slider .slick-slide {}

    .slider .slick-slide img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }


    /* make button larger and change their positions */
    .slick-prev,
    .slick-next {
        width: 50px;
        height: 50px;
        z-index: 1;
    }

    .slick-prev {
        left: 5px;
    }

    .slick-next {
        right: 5px;
    }

    .slick-prev:before,
    .slick-next:before {
        font-size: 40px;
        text-shadow: 0 0 10px rgba(0, 0, 0, 0.5);
    }


    /* General slick slider styling */
    .slick-slide:focus,
    .slick-slide:focus {
        outline: none;
        /* remove default outline when on :focus */
    }

    /* hide dots and arrow buttons when slider is not hovered */
    .slick-slider:not(:hover) .slick-arrow,
    .slick-slider:not(:hover) .slick-dots {
        opacity: 0;
    }

    /* transition effects for opacity */
    .slick-arrow {
        transition: opacity 0.5s ease-out;
    }


    /* Loading effects for main slider */
    .slider {
        background: url(img/tail-spin.svg);
        background-repeat: no-repeat;
        background-position: center;
        background-size: 100px 100px;

        min-height: 100px;
    }

    .slider img.slick-loading {
        opacity: 0;
    }

    .slider img {
        transition: opacity 0.3s ease 0s;
    }

    .slider .slick-loading:after {
        content: 'loading'
    }
</style>
@endpush
@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                <div class="card">
                    <div class="card-header d-flex align-items-center justify-content-between border-0 pt-6">
                        <div class="card-title">
                            <h4 class="border-bottom">Laporan Warga Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.report.index') }}">Back</a>
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body pt-0 mt-5">
                        <div class="table-responsive row p-0 px-4">
                            <div class="col-3">
                                <label for="" class=" mb-2">Gambar/ Foto</label><br>
                                @if ($report->image)
                                    <div class="slider">
                                        <a href="{{ asset($report->image) }}" data-lightbox="lightbox">
                                            <img data-lazy="{{ asset($report->image) }}" alt="ImageThumbnail">
                                        </a>
                                    </div>
                                @else
                                    <img src="{{ asset('assets/media/images/default-pict.jpg') }}" width="300px" />
                                @endif
                            </div>
                            <div class="col-1">&nbsp;</div>
                            <div class="col-8">
                                <table width=100%>
                                    {{-- <tr height="40px">
                                        <td width=30%>Dibuat Oleh</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $report->warga?->name }}</h6>
                                        </td>
                                    </tr> --}}
                                    <tr height="40px">
                                        <td width=30%>Nama</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $report->name ?? "tidak menginputkan nama" }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Kategori Laporan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $report->reportCategory?->name }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Isi Laporan</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ $report->report }}</h6>
                                        </td>
                                    </tr>
                                    <tr height="40px">
                                        <td width=30%>Dibuat Tanggal</td>
                                        <td width=3%>:</td>
                                        <td>
                                            <h6 class="font-weight-medium mb-0 mt-0">{{ date('l, d F Y H:i', strtotime($report->created_at)) }}</h6>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
@push('script')
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js" integrity="sha512-k2GFCTbp9rQU412BStrcD/rlwv1PYec9SNrkbQlo6RZCf75l6KcC3UwDY8H5n5hl4v77IDtIPwOk9Dqjs/mMBQ==" crossorigin="anonymous"></script>

    <script type="text/javascript">
        $(document).ready(function() {

            $('.slider-thumbnails').slick({
                infinite: false,
                slidesToShow: 3,
                slidesToScroll: 1,
                asNavFor: '.slider',
                focusOnSelect: true
            });

            $('.slider').slick({
                infinite: false,
                lazyLoad: 'ondemand',
                asNavFor: '.slider-thumbnails',
            });

        });
    </script>
@endpush