@extends('admin.admin_master')

@section('admin')

				<!-- Content Body -->
				 
				<div class="u-body">
					<div class="row">
						<div class="col-md-12">						
							@if(session('success'))
								<div class="alert alert-success-soft fade show" role="alert">
									<span class="alert-icon ti-alert mr-3"></span>
									<strong>{{ session('success') }}</strong>
								</div>  									
							@endif    
						</div>  
					</div>  
					<div class="row"> 
						<div class="col-md-5 col-lg-4">
							<!-- Card -->
							<div class="card mb-5">
								<!-- Card Image -->
								<img class="card-img-top" src="{{asset('assets/img-temp/500x280/cnhs.jpeg')}}" alt="Image Description">
								<!-- End Card Image -->

								<!-- Card Body -->
								<div class="card-body text-center pt-0">
											
									@if($account->photo == "none")
										<img class="u-avatar-lg u-avatar-minus-half-offset rounded-circle mb-4" src="{{asset('assets/img-temp/avatars/user-unknown.jpg')}}" alt="Avatar">
									@else
										<img class="u-avatar-lg u-avatar-minus-half-offset rounded-circle mb-4" src="{{asset($account->photo)}}" alt="Avatar">
									@endif
									<h3 class="mb-1">{{$account->firstname}} {{$account->lastname}}</h3>
									<h5 class="text-muted mb-4">Administrator Account</h5>

								</div>
								<!-- End Card Body -->

								<!-- Card Footer -->
								<footer class="card-footer border-top p-0">
									<!-- Buttons -->
									<div class="row no-gutters">
										<div class="col-md-6 border-right">
											<a class="btn btn-link btn-with-icon btn-block font-weight-semi-bold py-4" data-toggle="modal" href="#exampleModalCenter0">
												<span class="ti-key u-icon-sm u-icon-simple mr-3"></span>
												Change Password
											</a>
										</div>

										<div class="col-md-6">
											<a class="btn btn-link btn-with-icon btn-block font-weight-semi-bold py-4" data-toggle="modal" href="#exampleModalCenter1">
												<span class="ti-pencil u-icon-sm u-icon-simple mr-3"></span>
												Update Information
											</a>
										</div>
									</div>
									<!-- End Buttons -->
								</footer>
								<!-- End Card Footer -->
							</div>
							<!-- End Card -->
						</div>

						<div class="col-md-7 col-lg-8">
							<!-- Card -->
							<div class="card mb-5">
								<!-- Card Header -->
								<header class="card-header">
									<div class="d-flex align-items-center justify-content-between">
										<h2 class="h4 card-header-title">Profile Information</h2>
									</div>
								</header>
								<!-- End Card Header -->

								<!-- Card Body -->
								<div class="card-body py-0">
									<!-- Simple List Group -->
									<ul class="list-group">
										<!-- List Group Item -->
										<li class="list-group-item px-3">
											<div class="media align-items-center  mb-3">
												<!-- Icon -->
												<!-- <div class="u-icon u-icon-xs rounded-circle bg-danger text-white mr-2">
													<span class="ti-dribbble"></span>
												</div> -->
												<!-- End Icon -->

												<!-- Title -->
												<div class="media-body">
													<h4 class="font-weight-normal mb-0"><a class="link-dark" href="#">Name:</a></h4>
												</div>
												<!-- End Title -->

												<!-- Date -->
												<span class="ml-auto">
													<b>{{$account->firstname}} {{$account->lastname}}</b>
												</span>
												<!-- End Date -->
											</div>
											
											<div class="media align-items-center  mb-3">
												<!-- Icon -->
												<!-- <div class="u-icon u-icon-xs rounded-circle bg-danger text-white mr-2">
													<span class="ti-dribbble"></span>
												</div> -->
												<!-- End Icon -->

												<!-- Title -->
												<div class="media-body">
													<h4 class="font-weight-normal mb-0"><a class="link-dark" href="#">Account Type:</a></h4>
												</div>
												<!-- End Title -->

												<!-- Date -->
												<span class="ml-auto">
													<b>{{$account->accounttype}}</b>
												</span>
												<!-- End Date -->
											</div>
											
											<div class="media align-items-center  mb-3">
												<!-- Icon -->
												<!-- <div class="u-icon u-icon-xs rounded-circle bg-danger text-white mr-2">
													<span class="ti-dribbble"></span>
												</div> -->
												<!-- End Icon -->

												<!-- Title -->
												<div class="media-body">
													<h4 class="font-weight-normal mb-0"><a class="link-dark" href="#">Email:</a></h4>
												</div>
												<!-- End Title -->

												<!-- Date -->
												<span class="ml-auto">
													<b>{{$account->email}}</b>
												</span>
												<!-- End Date -->
											</div>
											<div class="media align-items-center  mb-3">
												<!-- Icon -->
												<!-- <div class="u-icon u-icon-xs rounded-circle bg-danger text-white mr-2">
													<span class="ti-dribbble"></span>
												</div> -->
												<!-- End Icon -->

												<!-- Title -->
												<div class="media-body">
													<h4 class="font-weight-normal mb-0"><a class="link-dark" href="#">Account ID:</a></h4>
												</div>
												<!-- End Title -->

												<!-- Date -->
												<span class="ml-auto">
													<b>{{$account->accountid}}</b>
												</span>
												<!-- End Date -->
											</div>
											
											<div class="media align-items-center  mb-3">
												<!-- Icon -->
												<!-- <div class="u-icon u-icon-xs rounded-circle bg-danger text-white mr-2">
													<span class="ti-dribbble"></span>
												</div> -->
												<!-- End Icon -->

												<!-- Title -->
												<div class="media-body">
													<h4 class="font-weight-normal mb-0"><a class="link-dark" href="#">Status:</a></h4>
												</div>
												<!-- End Title -->

												<!-- Date -->
												<span class="ml-auto">
													<b>{{$account->status}}</b>
												</span>
												<!-- End Date -->
											</div>
										</li>
										<!-- End List Group Item -->
									</ul>
									<!-- End Simple List Group -->
								</div>
								<!-- End Card Body -->

								<!-- Card Footer -->
								<footer class="card-footer d-flex align-items-center justify-content-between">

								</footer>
								<!-- End Card Footer -->
							</div>
							<!-- End Card -->

						</div>
					</div>
				</div>
				<!-- End Content Body -->

		</main>
		<!-- End Main -->
@endsection