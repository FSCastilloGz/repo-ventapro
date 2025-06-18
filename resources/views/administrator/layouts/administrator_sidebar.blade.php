					<div id="kt_app_sidebar" class="app-sidebar flex-column" data-kt-drawer="true" data-kt-drawer-name="app-sidebar" data-kt-drawer-activate="{default: true, lg: false}" data-kt-drawer-overlay="true" data-kt-drawer-width="225px" data-kt-drawer-direction="start" data-kt-drawer-toggle="#kt_app_sidebar_mobile_toggle">
						<!--begin::Logo-->
						<div class="app-sidebar-logo px-6" id="kt_app_sidebar_logo">
							<!--begin::Logo image-->
							<a href="index.html">
								<img alt="Logo" src="{{asset('media/logos/Vector_2.svg')}}" class="h-25px app-sidebar-logo-default" />
								<img alt="Logo" src="{{asset('media/logos/Vector.svg')}}" class="h-20px app-sidebar-logo-minimize" />
							</a>
							<!--end::Logo image-->
							<!--begin::Sidebar toggle-->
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
										<div data-kt-menu-trigger="click" class="{{ request()->routeIs('administrator.dashboard.index') || request()->routeIs('administrator.daspos.index') ? 'menu-item here show menu-accordion' : 'menu-item menu-accordion' }}">
											<!--begin:Menu link-->
											<span class="menu-link">
												<span class="menu-icon">
													<i class="ki-duotone ki-element-11 fs-2">
														<span class="path1"></span>
														<span class="path2"></span>
														<span class="path3"></span>
														<span class="path4"></span>
													</i>
												</span>
												<span class="menu-title">Paneles</span>
												<span class="menu-arrow"></span>
											</span>
											<!--end:Menu link-->
											<!--begin:Menu sub-->
											<div class="menu-sub menu-sub-accordion">
												<!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="{{ request()->routeIs('administrator.dashboard.index') ? 'menu-link active' : 'menu-link' }}" href="{{route('administrator.dashboard.index')}}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">Comercio</span>
													</a>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
												<!--begin:Menu item-->
												<div class="menu-item">
													<!--begin:Menu link-->
													<a class="{{ request()->routeIs('administrator.daspos.index') ? 'menu-link active' : 'menu-link' }}" href="{{route('administrator.daspos.index')}}">
														<span class="menu-bullet">
															<span class="bullet bullet-dot"></span>
														</span>
														<span class="menu-title">POS</span>
													</a>
													<!--end:Menu link-->
												</div>
												<!--end:Menu item-->
											</div>
											<!--end:Menu sub-->
										</div>
										<!--end:Menu item-->
										<!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">INVENTARIO</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="{{ request()->routeIs('administrator.category.index') ||
                                            request()->routeIs('administrator.category.create') ||
                                            request()->routeIs('administrator.category.edit') ||
                                            request()->routeIs('administrator.category.show') ? 'menu-link active' : 'menu-link' }}" href="{{ route('administrator.category.index') }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-price-tag fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    </i>
												</span>
												<span class="menu-title">Categorias</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
										<!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="{{ request()->routeIs('administrator.product.index') ||
                                            request()->routeIs('administrator.product.create') ||
                                            request()->routeIs('administrator.product.edit') ||
                                            request()->routeIs('administrator.product.show') ? 'menu-link active' : 'menu-link' }}" href="{{ route('administrator.product.index') }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-package fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    </i>
												</span>
												<span class="menu-title">Productos</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="{{ request()->routeIs('administrator.brand.index') || request()->routeIs('administrator.brand.create') || request()->routeIs('administrator.brand.edit') || request()->routeIs('administrator.brand.show') ? 'menu-link active' : 'menu-link' }}" href="{{ route('administrator.brand.index') }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-barcode fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                    <span class="path6"></span>
                                                    <span class="path7"></span>
                                                    <span class="path8"></span>
                                                    </i>
												</span>
												<span class="menu-title">Marcas</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="{{ request()->routeIs('administrator.presentation.index') ||
                                            request()->routeIs('administrator.presentation.create') ||
                                            request()->routeIs('administrator.presentation.edit') ||
                                            request()->routeIs('administrator.presentation.show') ? 'menu-link active' : 'menu-link' }}" href="{{ route('administrator.presentation.index') }}">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-lots-shopping fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                    <span class="path6"></span>
                                                    <span class="path7"></span>
                                                    <span class="path8"></span>
                                                    </i>
												</span>
												<span class="menu-title">Presentaciones</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">COMPRAS</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="menu-link" href="#">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-courier fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
                                                </span>
                                                <span class="menu-title">Proveedores</span>
                                            </a>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="menu-link" href="#">
                                                    <span class="menu-icon">
                                                    <i class="ki-duotone ki-truck fs-2">
                                                    <span class="path1"></span>
                                                    <span class="path2"></span>
                                                    <span class="path3"></span>
                                                    <span class="path4"></span>
                                                    <span class="path5"></span>
                                                    </i>
												</span>
												<span class="menu-title">Ordenes de compra</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="menu-link" href="#">
												<span class="menu-icon">
													<i class="ki-duotone ki-delivery-3 fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                    </i>
												</span>
												<span class="menu-title">Compras</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">VENTAS</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="menu-link" href="#">
												<span class="menu-icon">
                                                    <i class="ki-duotone ki-user fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </span>
                                                <span class="menu-title">Clientes</span>
                                            </a>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="menu-link" href="#">
                                                <span class="menu-icon">
                                                    <i class="ki-duotone ki-basket fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                        <span class="path3"></span>
                                                        <span class="path4"></span>
                                                    </i>
                                                </span>
												<span class="menu-title">Ventas</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
										<div class="menu-item pt-5">
											<!--begin:Menu content-->
											<div class="menu-content">
												<span class="menu-heading fw-bold text-uppercase fs-7">MOVIMIENTOS</span>
											</div>
											<!--end:Menu content-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
											<!--begin:Menu link-->
											<a class="menu-link" href="#">
                                                <span class="menu-icon">
                                                    <i class="ki-duotone ki-minus-square fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </span>
												<span class="menu-title">Ingreso de salida</span>
											</a>
											<!--end:Menu link-->
										</div>
										<!--end:Menu item-->
                                        <!--begin:Menu item-->
                                        <div class="menu-item">
                                            <!--begin:Menu link-->
                                            <a class="menu-link" href="#">
                                                <span class="menu-icon">
                                                    <i class="ki-duotone ki-arrow-right-left fs-2">
                                                        <span class="path1"></span>
                                                        <span class="path2"></span>
                                                    </i>
                                                </span>
                                                <span class="menu-title">Cardex</span>
                                            </a>
                                            <!--end:Menu link-->
                                        </div>
                                        <!--end:Menu item-->
									</div>
									<!--end::Menu-->
								</div>
								<!--end::Scroll wrapper-->
							</div>
							<!--end::Menu wrapper-->
						</div>
						<!--end::sidebar menu-->
					</div>
