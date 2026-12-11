@extends('layouts.master', 
[
    'title' => "Data Warga RT $rt", 
    'breadcrumbTitle' => "Data Warga RT $rt", 
    'breadcrumbRoute' => route('admins.folks.index'),
    'breadcrumbHeader' => "Data Warga RT $rt", 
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
                            <h4 class="border-bottom">Data Warga Detail</h4>
                        </div>
                        <div class="">
                            <a class="btn btn-sm btn-secondary" href="{{ route('admins.folks.index') }}">Back</a>
                        </div>
                    </div>
                    <div class="separator mb-6"></div>
                    <div class="card-body row pt-0 mt-5">
                        <h4 class="border-bottom mb-1">Nomor Kartu Keluarga : {{ $kk }}</h4>
                        <h4 class="border-bottom mb-3">Total dalam satu Keluarga : {{ count($folks) }} Orang</h4>
                        @foreach ($folks as $folk)
                        <div class="col-xxl-6 table-responsive p-0 px-4 mb-10">
                            <div class="card p-3" style="background-color: rgb(239, 239, 239)">
                                <label for="" class=" mb-2">Gambar/ Foto</label><br>
                                <div class="text-center mb-2">
                                    @if ($image = $folk->avatar)
                                        <div class="slider">
                                            <a href="{{ asset($folk->avatar) }}" data-lightbox="lightbox">
                                                <img data-lazy="{{ asset($folk->avatar) }}" alt="ImageThumbnail">
                                            </a>
                                        </div>
                                    @else
                                        <img src="{{ asset('assets/media/images/default-pict.jpg') }}" width="300px" />
                                    @endif
                                </div>
                                <div class="mb-2">
                                    <table width=100%>
                                        <tr height="40px">
                                            <td width=30%>Nama</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->name }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Posisi</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->getTranslatedTypeAttribute() }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Klasifikasi</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->getTranslatedClassificationAttribute() }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Jenis Kelamin</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->getTranslatedGenderAttribute() }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Tempat, Tanggal Lahir</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->place_birth . ", " . date('d F Y', strtotime($folk->date_birth)) }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>KK</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->kk }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>NIK</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->nik }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Nomor Rumah</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->house_number }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Nomor Telepon</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->phone }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Nomor WhatsApp</td>
                                            <td width=3%>:</td>
                                            <td>
                                                <h6 class="font-weight-medium mb-0 mt-0">{{ $folk->whatsapp }}</h6>
                                            </td>
                                        </tr>
                                        <tr height="40px">
                                            <td width=30%>Status Warga</td>
                                            <td width=3%>:</td>
                                            <td>
                                                @if ($folk->citizen_status == "Warga")
                                                    <span class='badge bg-success text-white m-1'>Warga</span></div>
                                                @else
                                                    <span class='badge bg-warning text-white m-1'>Non Warga</span></div>
                                                @endif   
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                        @endforeach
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