<!--begin::Sidebar-->
<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
	<!--begin::Logo-->
	<div class="app-sidebar-logo px-6 justify-content-center" id="kt_app_sidebar_logo">
		<!--begin::Logo image-->
		<a href="#">
			<img alt="Logo" src="{{ asset('assets/media/images/logo4.png') }}" class="h-55px app-sidebar-logo-default" />
			<img alt="Logo" src="{{ asset('assets/media/images/logo4.png') }}" class="h-50px app-sidebar-logo-minimize" />
		</a>
		<div id="kt_app_sidebar_toggle" class="app-sidebar-toggle btn btn-icon btn-shadow btn-sm btn-color-muted btn-active-color-primary h-30px w-30px position-absolute top-50 start-100 translate-middle rotate" data-kt-toggle="true" data-kt-toggle-state="active" data-kt-toggle-target="body" data-kt-toggle-name="app-sidebar-minimize">
			<i class="ki-duotone ki-black-left-line fs-3 rotate-180">
				<span class="path1"></span>
				<span class="path2"></span>
			</i>
		</div>
		<!--end::Sidebar toggle-->
	</div>
	<!--end::Logo-->
	<!--begin::sidebar menu-->
	<div class="app-sidebar-menu overflow-hidden flex-column-fluid">
		<!--begin::Menu wrapper-->
		<div id="kt_app_sidebar_menu_wrapper" class="app-sidebar-wrapper">
			<!--begin::Scroll wrapper-->
			<div id="kt_app_sidebar_menu_scroll" class="scroll-y my-5 mx-3" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_app_sidebar_logo, #kt_app_sidebar_footer" data-kt-scroll-wrappers="#kt_app_sidebar_menu" data-kt-scroll-offset="5px" data-kt-scroll-save-state="true">
				<!--begin::Menu-->
				<div class="menu menu-column menu-rounded menu-sub-indention fw-semibold fs-6" id="#kt_app_sidebar_menu" data-kt-menu="true" data-kt-menu-expand="false">
					<!--begin:Menu item-->
					<div class="menu-item">
						<div class="menu-content pb-2">
							<span class="menu-section text-muted text-uppercase fs-8 ls-1">Menu Utama</span>
						</div>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.dashboard') ? 'active' : '' }}" href="{{ route('admins.dashboard') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-house" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Dashboard</span>
						</a>
					</div>
					{{-- @can('admin') --}}
					<div data-kt-menu-trigger="click" class="menu-item menu-accordion {{ request()->routeIs(['admins.area-setting.*', 'admins.users.*', 'admins.roles.*', 'admins.permission.*', 'admins.activity-log.*']) ? 'show' : '' }}">
						<span class="menu-link ">
							<span class="menu-icon">
								<i class="fa-solid fa-user-shield" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Menu Admin</span>
							<span class="menu-arrow"></span>
						</span>
						<div class="menu-sub menu-sub-accordion menu-active-bg">
							@role('Super Admin')
							<div class="menu-item ">
								<a class="menu-link {{ request()->routeIs('admins.area-setting.*') ? ' active' : '' }}"
									href="{{ route('admins.area-setting.index') }}">
									<span class="menu-bullet">
										<span class="bullet bullet-dot"></span>
									</span>
									<span class="menu-title">Area Setting</span>
								</a>
							</div>
							@endrole
							<div class="menu-item ">
								<a class="menu-link {{ request()->routeIs('admins.permission.*') ? ' active' : '' }}"
									href="{{ route('admins.permission.index') }}">
									<span class="menu-bullet">
										<span class="bullet bullet-dot"></span>
									</span>
									<span class="menu-title">Permission</span>
								</a>
							</div>
							<div class="menu-item">
								<a class="menu-link {{ request()->routeIs('admins.roles.*') ? ' active' : '' }}"
									href="{{ route('admins.roles.index') }}">
									<span class="menu-bullet">
										<span class="bullet bullet-dot"></span>
									</span>
									<span class="menu-title">Role</span>
								</a>
							</div>
							<div class="menu-item">
								<a class="menu-link {{ request()->routeIs('admins.users.*') ? ' active' : '' }}"
									href="{{ route('admins.users.index') }}">
									<span class="menu-bullet">
										<span class="bullet bullet-dot"></span>
									</span>
									<span class="menu-title">Admin</span>
								</a>
							</div>
							<div class="menu-item">
								<a class="menu-link {{ request()->routeIs('admins.activity-log.*') ? ' active' : '' }}"
									href="{{ route('admins.activity-log.index') }}">
									<span class="menu-bullet">
										<span class="bullet bullet-dot"></span>
									</span>
									<span class="menu-title">Activity Log</span>
								</a>
							</div>
						</div>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.folks.*') ? ' active' : '' }}"
							href="{{ route('admins.folks.index') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-people-roof" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Data Warga</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.information.*') ? ' active' : '' }}"
							href="{{ route('admins.information.index') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-circle-info" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Informasi RT</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.report.*') ? ' active' : '' }}"
							href="{{ route('admins.report.index') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-flag" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Laporan Warga</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.bill-type.*') ? ' active' : '' }}"
							href="{{ route('admins.bill-type.index') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-money-bills" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Jenis Tagihan</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.bill.*') ? ' active' : '' }}"
							href="{{ route('admins.bill.index') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-file-invoice" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Tagihan</span>
						</a>
					</div>
					<div class="menu-item">
						<a class="menu-link {{ request()->routeIs('admins.cash.*') ? ' active' : '' }}"
							href="{{ route('admins.cash.index') }}">
							<span class="menu-icon">
								<i class="fa-solid fa-wallet" style="color: #ffffff;"></i>
							</span>
							<span class="menu-title">Kas</span>
						</a>
					</div>
					
					{{-- @endcan --}}

				</div>
				<!--end::Menu-->
			</div>
			<!--end::Scroll wrapper-->
		</div>
		<!--end::Menu wrapper-->
	</div>
	<!--end::sidebar menu-->
	<!--begin::Footer-->
	<div class="app-sidebar-footer flex-column-auto pt-2 pb-6 px-6" id="kt_app_sidebar_footer">
		<form action="{{ route('logout') }}" method="POST">
			@csrf
			<button class="btn btn-flex flex-center btn-custom btn-primary overflow-hidden text-nowrap px-0 h-40px w-100" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click" title="">
				<span class="btn-label">Sign Out</span>
			</button>
		</form>
		{{-- <a href="{{ route('logout') }}" class="btn btn-flex flex-center btn-custom btn-primary overflow-hidden text-nowrap px-0 h-40px w-100" data-bs-toggle="tooltip" data-bs-trigger="hover" data-bs-dismiss-="click" title="">
			<span class="btn-label">Sign Out</span>
		</a> --}}
	</div>
	<!--end::Footer-->
</div>
<!--end::Sidebar-->