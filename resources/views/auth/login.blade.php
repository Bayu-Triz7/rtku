<!DOCTYPE html>
<html lang="en">
	<!--begin::Head-->
	<head><base href="../../../"/>
		@include('layouts.partials.style')
        <style>
            @media only screen and (min-width: 992px) {
                .h-lg-75px {
                    height: 175px !important;
                }
            }
            .input_password {
                padding: .775rem 1rem !important;
                border: 1px solid #dbdfe9;
                transition: border-color .15s ease-in-out,box-shadow .15s ease-in-out;
                border-radius: .475rem;
            }
            .form-control input {
                font-weight: 500;
                line-height: 1.5;
                outline: 0 !important;
                background: transparent !important;
            }
            .form-control button {
                padding-right: 0;
            }
            .form-control {
                fill: none !important;
                background: transparent !important;
            }
        </style>
	</head>
	<!--end::Head-->
	<!--begin::Body-->
	<body id="kt_body" class="app-blank">
		<!--end::Theme mode setup on page load-->
		<!--begin::Root-->
		<div class="d-flex flex-column flex-root" id="kt_app_root">
			<!--begin::Authentication - Sign-in -->
			<div class="d-flex flex-column flex-lg-row flex-column-fluid">
				<!--begin::Body-->
				<div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
					<!--begin::Form-->
					<div class="d-flex flex-center flex-column flex-lg-row-fluid">
						<!--begin::Wrapper-->
						<div class="w-lg-500px p-10">
							<!--begin::Form-->
                            <form class="form w-100" novalidate="novalidate" id="kt_sign_in_form" action="{{ route('login') }}" method="POST">
                            @csrf
                                <!--begin::Heading-->
                                <div class="text-center mb-11">
                                    <!--begin::Title-->
                                    <h1 class="text-dark fw-bolder mb-5">Sign In to RT ku</h1>
                                    <!--end::Title-->
                                    <!--begin::Subtitle-->
                                    <div class="text-gray-500 fw-semibold fs-6">&nbsp</div>
                                    <!--end::Subtitle=-->
                                </div>
                                <x-alert.alert-validation />
								<!--begin::Heading-->
								<!--begin::Input group=-->
								<div class="fv-row mb-8">
									<!--begin::Email-->
                                    <label class="form-label fs-6 fw-bolder text-dark">Email</label>
                                    {{-- <input class="form-control form-control-lg form-control-solid" type="email" placeholder="Email Admin TOYA" name="email" autocomplete="off" value="{{ old('username') }}" /> --}}
									<input type="email" placeholder="Email" name="email" autocomplete="off" class="form-control bg-transparent" />
									<!--end::Email-->
								</div>
								<!--end::Input group=-->
								<div class="fv-row mb-6">
                                    <!--begin::Password-->
                                    <label class="form-label fw-bolder text-dark fs-6">Password</label>
									{{-- <input class="form-control form-control-lg form-control-solid" type="password" placeholder="Password Admin TOYA" name="password" autocomplete="off" /> --}}
                                    <div class="d-flex justify-content-between align-items-center form-control">
                                        <input type="password" placeholder="Password" name="password" id="password" autocomplete="off" class="border-transparent p-0 outline-0 shadow-transparent w-100 bg-transparent" />
                                        <button class="border-0 bg-transparent" type="button" onclick="togglePasswordVisibility()">
                                            <img id="passwordToggleIcon" src="{{ asset('assets/media/icons/hide.svg') }}" alt="">
                                        </button>
                                    </div>
									<!--end::Password-->
								</div>
								{{-- <div class="fv-row mb-2">
                                    <a onclick="togglePasswordVisibility()" type="button" class="btn-primary mt-2">Tampilkan/ Sembunyikan Password</a>
								</div> --}}
								<div class="fv-row mb-4">
                                    <input type="checkbox" name="remember_me" id="remember_me" value="1">
                                    <label class="form-label fw-bolder text-dark fs-6 mb-0" for="remember_me">Remember Me</label>
								</div>
                                <div class="fv-row mb-4">
                                </div>
								<!--end::Input group=-->
								<!--begin::Submit button-->
								<div class="d-grid mb-10">
									<button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
										<!--begin::Indicator label-->
										<span class="indicator-label">Sign In</span>
										<!--end::Indicator label-->
										<!--begin::Indicator progress-->
										<span class="indicator-progress">Please wait...
										<span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
										<!--end::Indicator progress-->
									</button>
								</div>
								<!--end::Submit button-->
							</form>
							<!--end::Form-->
						</div>
						<!--end::Wrapper-->
					</div>
					<!--end::Form-->
				</div>
				<!--end::Body-->
				<!--begin::Aside-->
                <div class="d-flex flex-lg-row-fluid w-lg-50 bgi-size-cover bgi-position-center order-1 order-lg-2" style="background-image: url(assets/media/misc/auth-bg.png)">
					<!--begin::Content-->
					<div class="d-flex flex-column flex-center py-7 py-lg-15 px-5 px-md-15 w-100">
						<!--begin::Logo-->
						<a href="../../demo1/dist/index.html" class="mb-0 mb-lg-12">
							<img alt="Logo" src="{{ asset('assets/media/images/logo4.png') }}" class="h-50px h-lg-75px" />
						</a>
						<!--end::Logo-->
						<!--begin::Image-->
						{{-- <img class="d-none d-lg-block mx-auto w-275px w-md-50 w-xl-500px mb-10 mb-lg-20" src="assets/media/misc/auth-screens.png" alt="" /> --}}
						<!--end::Image-->
						<!--begin::Title-->
						<h1 class="d-none d-lg-block text-white fs-2qx fw-bolder text-center mb-7">Fast, Efficient and Productive</h1>
						<!--end::Title-->
						<!--begin::Text-->
						<div class="d-none d-lg-block text-white fs-base text-center">
                            PT Cipta AnyaNugraha Creative (CAN Creative) adalah perusahaan yang <br>bergerak dibidang penyedia layanan IT sejak tahun 2015,<br>CAN Creative melayani jasa pembuatan aplikasi mobile Android IOS dan website. <br>Perusahaan memperluas produksinya dengan menambahkan layanan optimasi SEO,<br>pembuatan logo, serta maintenance hardware dan jaringan. <br>CAN Creative telah melayani ratusan mitra yang tersebar di seluruh Indonesia.
                        </div>
						<!--end::Text-->
					</div>
					<!--end::Content-->
				</div>
				<!--end::Aside-->
			</div>
			<!--end::Authentication - Sign-in-->
		</div>
		<!--end::Root-->
		<!--begin::Javascript-->
		<script>var hostUrl = "assets/";</script>
		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="assets/plugins/global/plugins.bundle.js"></script>
		<script src="assets/js/scripts.bundle.js"></script>
		<!--end::Global Javascript Bundle-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="assets/js/custom/authentication/sign-in/general.js"></script>
		<!--end::Custom Javascript-->
        <!--end::Javascript-->
        <script>
            const togglePasswordVisibility = () => {
                const passwordInput = document.getElementById("password");
                const passwordToggleIcon = document.getElementById("passwordToggleIcon");

                if (passwordInput.type === "password") {
                    passwordInput.type = "text";
                    passwordToggleIcon.src = "{{ asset('assets/media/icons/show.svg') }}"; 
                } else {
                    passwordInput.type = "password";
                    passwordToggleIcon.src = "{{ asset('assets/media/icons/hide.svg') }}";
                }
            }
        </script>
        @if (session('error'))
            <script>
                Swal.fire({
                    title: 'Gagal',
                    text: '{{ session('error') }}',
                    icon: 'error',
                    confirmButtonText: 'Ok'
                })
            </script>
        @endif
        @if (session('warning'))
            <script>
                Swal.fire({
                    title: 'Peringatan',
                    text: '{{ session('warning') }}',
                    icon: 'warning',
                    confirmButtonText: 'Ok'
                })
            </script>
        @endif
        @if (session('info'))
            <script>
                Swal.fire({
                    title: 'Informasi',
                    text: '{{ session('info') }}',
                    icon: 'info',
                    confirmButtonText: 'Ok'
                })
            </script>
        @endif
        <script>
            "use strict";

            // Class definition
            var KTSigninGeneral = function() {
                // Elements
                var form;
                var submitButton;
                var validator;

                // Handle form
                var handleForm = function(e) {
                    // Init form validation rules. For more info check the FormValidation plugin's official documentation:https://formvalidation.io/
                    validator = FormValidation.formValidation(
                        form, {
                            fields: {
                                'email': {
                                    validators: {
                                        notEmpty: {
                                            message: 'Email harus diisi'
                                        }
                                    }
                                },
                                'password': {
                                    validators: {
                                        notEmpty: {
                                            message: 'Password harus diisi'
                                        }
                                    }
                                }
                            },
                            plugins: {
                                trigger: new FormValidation.plugins.Trigger(),
                                bootstrap: new FormValidation.plugins.Bootstrap5({
                                    rowSelector: '.fv-row'
                                })
                            }
                        }
                    );

                    // Handle form submit
                    submitButton.addEventListener('click', function(e) {
                        // Prevent button default action
                        e.preventDefault();

                        // Validate form
                        validator.validate().then(function(status) {
                            if (status == 'Valid') {
                                // Show loading indication
                                submitButton.setAttribute('data-kt-indicator', 'on');

                                // Disable button to avoid multiple click
                                submitButton.disabled = true;


                                //   submit form
                                form.submit();
                            } else {
                                // Show error popup. For more info check the plugin's official documentation: https://sweetalert2.github.io/
                                Swal.fire({
                                    text: "Maaf, Inputan anda tidak valid, silahkan cek kembali",
                                    icon: "error",
                                    buttonsStyling: false,
                                    confirmButtonText: "Ok, Saya mengerti!",
                                    customClass: {
                                        confirmButton: "btn btn-primary"
                                    }
                                });
                            }
                        });
                    });
                }

                // Public functions
                return {
                    // Initialization
                    init: function() {
                        form = document.querySelector('#kt_sign_in_form');
                        submitButton = document.querySelector('#kt_sign_in_submit');

                        handleForm();
                    }
                };
            }();

            // On document ready
            KTUtil.onDOMContentLoaded(function() {
                KTSigninGeneral.init();
            });
        </script>
	</body>
	<!--end::Body-->
</html>