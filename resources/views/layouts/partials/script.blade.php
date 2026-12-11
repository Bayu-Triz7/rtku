        <!--begin::Javascript-->
		<script>var hostUrl = "assets/";</script>
		<!--begin::Global Javascript Bundle(mandatory for all pages)-->
		<script src="{{ asset('assets/plugins/global/plugins.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/scripts.bundle.js') }}"></script>

		<!--end::Global Javascript Bundle-->
		<!--begin::Vendors Javascript(used for this page only)-->
		<script src="{{ asset('assets/plugins/custom/datatables/datatables.bundle.js') }}"></script>
		<script src="{{ asset('assets/plugins/custom/tinymce/tinymce.bundle.js') }}"></script>
		<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js" type="text/javascript"></script>
		<!--end::Vendors Javascript-->
		<!--begin::Custom Javascript(used for this page only)-->
		<script src="{{ asset('assets/js/widgets.bundle.js') }}"></script>
		<script src="{{ asset('assets/js/custom/widgets.js') }}"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
		<script src="{{ url('https://cdnjs.cloudflare.com/ajax/libs/jquery.mask/1.14.16/jquery.mask.min.js') }}"></script>
		<!--end::Custom Javascript-->
		<!--end::Javascript-->
        @stack('js')
        @stack('script')
		<script>
			var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');
			$.ajaxSetup({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				}
			});
			
			$(document).on('click', '.btn-delete', function(e) {
				// var form = $("#" + e.target.dataset.id);
				var form = $("#"+$(this).data('id'));
				Swal.fire({
					title: 'Hapus Data',
					text: 'Anda yakin akan menghapus data ini ?, data yang telah dihapus tidak dapat dikembalikan',
					icon: "warning",
					showCancelButton: true,
					buttonsStyling: false,
					confirmButtonText: 'Hapus',
					cancelButtonText: 'Batal',
					customClass: {
						confirmButton: "btn fw-bold btn-danger",
						cancelButton: "btn fw-bold btn-active-light-primary"
					}
				}).then((res) => {
					if (res.isConfirmed) {
						form.submit();
						Swal.fire({
							title: 'loading...',
							text: 'Mohon tunggu sebentar',
							icon: 'info',
							showConfirmButton: false,
							allowOutsideClick: false,
							allowEscapeKey: false,
							allowEnterKey: false,
							onBeforeOpen: () => {
								Swal.showLoading()
							},
							timer: 2000,
						})
					} else {
						return false;
					}
				});
				return false;
			})
		</script>
		<script>
			$(document).on('click', '.btn-status', function(e) {
				var form = $("#" + e.target.dataset.id);
				Swal.fire({
					title: 'Ubah Status Data',
					text: 'Anda yakin ingin mengubah status data ini ?',
					icon: "question",
					showCancelButton: true,
					confirmButtonColor: 'success',
					cancelButtonColor: 'primary',
					confirmButtonText: 'Ubah',
					cancelButtonText: 'Batal',
				}).then((res) => {
					if (res.isConfirmed) {
						form.submit();
						Swal.fire({
							title: 'loading...',
							text: 'Mohon tunggu sebentar',
							icon: 'info',
							showConfirmButton: false,
							allowOutsideClick: false,
							allowEscapeKey: false,
							allowEnterKey: false,
							onBeforeOpen: () => {
								Swal.showLoading()
							},
							timer: 2000,
						})
					} else {
						return false;
					}
				});
				return false;
			})

			var images = document.querySelectorAll('img');

			for (var i = 0; i < images.length; i++) {
				replaceImage(images[i]);
			}

			function replaceImage(imageElement) {
				imageElement.onerror = function() {
					imageElement.onerror = null;
					imageElement.src = "{{ asset('assets/media/images/no-photos.png') }}";
				};
			}
		</script>
		@foreach (['success', 'error', 'warning', 'info'] as $message)
			@if (session($message))
				<script>
					Swal.fire({
						title: '{{ ucfirst($message) }}',
						text: "<?= session($message) ?>",
						icon: '{{ $message }}',
						confirmButtonText: 'Ok'
					})
				</script>
			@endif
		@endforeach