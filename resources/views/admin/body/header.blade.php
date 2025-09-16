		<!-- Header (Topbar) -->
		<header class="u-header">
			<!-- Header Left Section -->
			<div class="u-header-left">
				<!-- Header Logo -->
				<a class="u-header-logo">
					<img class="u-header-logo__icon" src="{{ asset('assets/svg/logo-mini.svg')}}" alt="Awesome Icon">
					<img class="u-header-logo__text" src="{{ asset('assets/svg/logo-text-light.svg')}}" alt="Awesome">
				</a>
				<!-- End Header Logo -->
			</div>
			<!-- End Header Left Section -->

			<!-- Header Middle Section -->
			<div class="u-header-middle">
				<!-- Sidebar Invoker -->
				<div class="u-header-section">
					<a class="js-sidebar-invoker u-header-invoker u-sidebar-invoker" href="#"
					   data-is-close-all-except-this="true"
					   data-target="#sidebar">
						<span class="ti-align-left u-header-invoker__icon u-sidebar-invoker__icon--open"></span>
						<span class="ti-align-justify u-header-invoker__icon u-sidebar-invoker__icon--close"></span>
					</a>
				</div>
				<!-- End Sidebar Invoker -->

				<!-- Header Search -->
				<div class="u-header-section justify-content-sm-start flex-grow-1 py-0">
					<div class="u-header-search"
					     data-search-mobile-invoker="#headerSearchMobileInvoker"
					     data-search-target="#headerSearch">
						<!-- Header Search Invoker (Mobile Mode) -->
						<a id="headerSearchMobileInvoker" class="u-header-search__mobile-invoker align-items-center" href="#">
							<span class="ti-search"></span>
						</a>
						<!-- End Header Search Invoker (Mobile Mode) -->

						<!-- Header Search Form -->
						<div id="headerSearch" class="u-header-search-form">
							<form action="/" class="w-100">
								<div class="input-group h-100">
									<button class="btn-link input-group-prepend u-header-search__btn" type="submit">
										<span class="ti-search"></span>
									</button>
									<input class="form-control u-header-search__field" type="search" placeholder="Type to search…">
								</div>
							</form>
						</div>
						<!-- End Header Search Form -->
					</div>
				</div>
				<!-- End Header Search -->

				<!-- Activities -->
				<div class="u-header-section">
					<div class="u-header-dropdown dropdown pt-1">
						<a id="activitiesInvoker" class="u-header-invoker d-flex align-items-center" href="#" role="button" aria-haspopup="true" aria-expanded="false"
						   data-toggle="dropdown"
						   data-offset="20">
						  <span class="position-relative">
								<span class="ti-email u-header-invoker__icon"></span>
								<span class="u-indicator u-indicator-top-right u-indicator-xxs bg-success"></span>
							</span>
						</a>

						<div class="u-header-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="activitiesInvoker" style="width: 360px;">
							<div class="card p-3">
								<div class="card-body p-0">
									<div class="list-group list-group-flush">
										<!-- Activity -->
										<!-- <a class="list-group-item link-dark px-0" href="#">
											<div class="media align-items-start">
												<img class="u-avatar-sm rounded-circle mr-3" src="{{ asset('assets/img-temp/avatars/user-unknown.jpg')}}" alt="Image description">

												<div class="media-body">
													<h5 class="h4 mb-1">Alfred Moreno</h5>
													<p class="text-muted text-lh-1_4 mb-0">A gentleman from New York discovered</p>
												</div>
											</div>
										</a> -->
										<!-- End Activity -->
									</div>
								</div>

								<hr class="my-3">

								<div class="card-footer border-0 p-0">
									<a class="font-weight-semi-bold" href="#">All emails</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- End Activities -->

				<!-- Notifications -->
				<div class="u-header-section">
					<div class="u-header-dropdown dropdown pt-1">
						<a id="notificationsInvoker" class="u-header-invoker d-flex align-items-center" href="#" role="button" aria-haspopup="true" aria-expanded="false"
						   data-toggle="dropdown"
						   data-offset="20">
						  <span class="position-relative">
								<span class="ti-bell u-header-invoker__icon"></span>
								<span class="u-indicator u-indicator-top-right u-indicator-xxs bg-danger"></span>
							</span>
						</a>

						<div class="u-header-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="notificationsInvoker" style="width: 360px;">
							<div class="card p-3">
								<div class="card-body p-0">
									<div class="list-group list-group-flush">
										<!-- Activity -->
										<!-- <a class="list-group-item link-dark px-0" href="#">
											<div class="media align-items-start">
												<div class="u-icon u-icon-sm rounded-circle bg-secondary text-white mr-3">
													<span class="ti-pinterest"></span>
												</div>

												<div class="media-body">
													<h5 class="h4 mb-1">Enhance Your Brand Potential</h5>
													<p class="text-muted text-lh-1_4 mb-0">A gentleman from New York discovered</p>
												</div>
											</div>
										</a> -->
										<!-- End Activity -->
									</div>
								</div>

								<hr class="my-3">

								<div class="card-footer border-0 p-0">
									<a class="font-weight-semi-bold" href="#">All activities</a>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- End Notifications -->

				<!-- User Profile -->

				<div class="u-header-section u-header-section--profile">
					<div class="u-header-dropdown dropdown">
						<a class="link-muted d-flex align-items-center" href="#" role="button" id="userProfileInvoker" aria-haspopup="true" aria-expanded="false"
						   data-toggle="dropdown"
						   data-offset="0">
						   	@if($account->photo == "none")
								<img class="u-header-avatar img-fluid rounded-circle mr-md-3" src="{{ asset('assets/img-temp/avatars/user-unknown.jpg')}}" alt="User Profile">
							@else
								<img class="u-header-avatar img-fluid rounded-circle mr-md-3" src="{{ asset($account->photo)}}" alt="User Profile">
							@endif
						   <span class="text-dark d-none d-md-inline-flex align-items-center">
								{{$account->lastname}}, {{$account->firstname}}
								<span class="ti-angle-down text-muted ml-4"></span>
							</span>
						</a>

						<div class="u-header-dropdown__menu dropdown-menu dropdown-menu-right" aria-labelledby="userProfileInvoker" style="width: 260px;">
							<div class="card p-3">
								<div class="card-body p-0">
									<ul class="list-unstyled mb-0">
										<li class="mb-3">
											<a class="link-dark" href="{{route('admin.profile',['id' => $account->id])}}">View Profile</a>
										</li>
										<!-- <li class="mb-3">
											<a class="link-dark" href="#">Settings</a>
										</li> -->
										<li>
											<a class="link-dark" href="{{route('out')}}">Sign Out</a>
										</li>
									</ul>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- End User Profile -->
			</div>
			<!-- End Header Middle Section -->
		</header>
		<!-- End Header (Topbar) -->