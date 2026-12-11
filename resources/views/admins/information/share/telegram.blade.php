<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="author" content="CAN CREATIVE">
    <meta name="description" content="{{ $information->description }}">
    <meta property="og:title" content="{{ $information->title }}">
    <meta property="og:description" content="{{ $information->description }}">
    <meta name="robots" content="all" />
    <meta property="og:image" content="{{ asset($information->thumb) }}">
    <meta property="og:url" content="{{ env('APP_URL') }}">
    <link rel="canonical" href="{{ env('APP_URL') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $information->title }}">
    <meta name="twitter:description" content="{{ $information->description }}">
    <meta name="twitter:image" content="{{ asset($information->thumb) }}">
    <title>Informasi RT {{ $rt }}</title>
    
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" />
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick-theme.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/css/lightbox.css" integrity="sha512-Woz+DqWYJ51bpVk5Fv0yES/edIMXjj3Ynda+KWTIkGoynAMHrqTcDUQltbipuiaD5ymEo9520lyoVOo9jCQOCA==" crossorigin="anonymous" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        img {
            max-width: 100%;
            height: auto;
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
            height: 100%;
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
</head>
<body>
    <div class="container">
        {{-- {{ dd($information->thumb) }} --}}
        @if ($information->thumb)
        <div class="mb-6 text-center">
            <div class="slider">
                <a href="{{ url(asset($information->thumb)) }}" data-lightbox="lightbox">
                    <img data-lazy="{{ url(asset($information->thumb)) }}" alt="ImageThumbnail">
                </a>
            </div>
        </div>
        @endif
        <div class="mb-4">
            <h4 class="fw-bolder">Judul Informasi :</h4>
            <p>{{ $information->title }}</p>
        </div>
        <div class="mb-4">
            <h4 class="fw-bolder">Keterangan :</h4>
            <?= $information->description; ?>
        </div>
    </div>
    
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.js" integrity="sha512-8Z5++K1rB3U+USaLKG6oO8uWWBhdYsM3hmdirnOEWp8h2B1aOikj5zBzlXs8QOrvY9OxEnD2QDkbSKKpfqcIWw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.0/jquery.min.js" integrity="sha512-3gJwYpMe3QewGELv8k/BX9vcqhryRdzRMxVfq6ngyWXwo03GFEzjsUm8Q7RZcHPHksttq7/GFoxjCVUjkjvPdw==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.3/js/lightbox.min.js" integrity="sha512-k2GFCTbp9rQU412BStrcD/rlwv1PYec9SNrkbQlo6RZCf75l6KcC3UwDY8H5n5hl4v77IDtIPwOk9Dqjs/mMBQ==" crossorigin="anonymous"></script>
    <script>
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
</body>
</html>
