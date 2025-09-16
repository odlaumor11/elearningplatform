<!DOCTYPE html>
<html lang="en" class="no-js">
	<!-- Head -->
	<head>
		<title>Dashboard | e-Learning</title>

		<!-- Meta -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">

		<!-- Favicon -->
		<link rel="shortcut icon" href="favicon.png" type="image/x-icon">

		<!--  Social tags -->
		<meta name="keywords" content="Awesome Dashboard UI Kit, Bootstrap, Template, Theme, Freebies, MIT license, Free, Download">
		<meta name="description" content="Awesome Dashboard UI Kit is a beautiful Open Source Bootstrap 4 Dashboard UI Kit crafted by Htmlstream.">
		<meta name="author" content="htmlstream.com">

		<!-- Schema.org -->
		<meta itemprop="name" content="Awesome Dashboard UI Kit">
		<meta itemprop="description" content="Awesome Dashboard UI Kit is a beautiful Open Source Bootstrap 4 Dashboard UI Kit crafted by Htmlstream.">
		<meta itemprop="image" content="{{ asset('assets/img-temp/aduik-preview.png')}}">

		<!-- Twitter Card -->
		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:site" content="@htmlstream">
		<meta name="twitter:title" content="Awesome Dashboard UI Kit">
		<meta name="twitter:description" content="Awesome Dashboard UI Kit is a beautiful Open Source Bootstrap 4 Dashboard UI Kit crafted by Htmlstream.">
		<meta name="twitter:creator" content="@htmlstream">
		<meta name="twitter:image" content="{{ asset('assets/img-temp/aduik-preview.png')}}">

		<!-- Open Graph -->
		<meta property="og:type" content="website">
		<meta property="og:site_name" content="Htmlstream">
		<meta property="og:title" content="Awesome Dashboard UI Kit">
		<meta property="og:description" content="Awesome Dashboard UI Kit is a beautiful Open Source Bootstrap 4 Dashboard UI Kit crafted by Htmlstream.">
		<meta property="og:url" content="https://htmlstream.com/preview/awesome-dashboard-ui-kit/">
		<meta property="og:locale" content="en_US">
		<meta property="og:image" content="{{ asset('assets/img-temp/aduik-preview.png')}}">
		<meta property="og:image:secure_url" content="{{ asset('assets/img-temp/aduik-preview.png')}}">

		<!-- Web Fonts -->
		<link href="//fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">

		<!-- Components Vendor Styles -->
		<link rel="stylesheet" href="{{ asset('assets/vendor/themify-icons/themify-icons.css')}}">
		<link rel="stylesheet" href="{{ asset('assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.css')}}">

		<!-- Theme Styles -->
		<link rel="stylesheet" href="{{ asset('assets/css/theme.css')}}">
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
	</head>
	<!-- End Head -->

	<!-- Body -->
	<body>

		@include('admin.body.header')
		<!-- Main -->
		<main class="u-main">
		
		@include('admin.body.sidebar')
		@include('admin.body.footer')


		<!-- Large Size -->
		<div class="modal fade bd-example-modal-lg" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabelLarge" aria-hidden="true">
			<div class="modal-dialog modal-lg" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title" id="exampleModalLabelLarge">Create Teacher Account</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
								
					<!-- Create Account Form -->
					<form action="/">
						<div class="modal-body">			
							<!-- Card -->
							<div class="card">
								<!-- Card Body -->
								<div class="card-body p-4 p-lg-7">
									<div class="row">										
										<div class="col-sm-4 mb-3">	
											<!-- Last Name -->
											<div class="form-group">
												<label for="fullName">Lastname</label>
												<input id="ln" class="form-control" type="text" placeholder="Your last name">
											</div>
											<!-- End Last Name -->
										</div>					
										<div class="col-sm-4 mb-3">	
											<!-- First Name -->
											<div class="form-group">
												<label for="fullName">Firstname</label>
												<input id="fn" class="form-control" type="text" placeholder="Your first name">
											</div>
											<!-- End First Name -->
										</div>					
										<div class="col-sm-4 mb-3">												
											<!-- MI -->
											<div class="form-group">
												<label for="fullName">Middle Initial</label>
												<input id="mi" class="form-control" type="text" placeholder="Your middle initial">
											</div>
											<!-- End MI -->
										</div>					
									</div>
									
									<div class="row">
										<div class="col-sm-6 mb-3">		
											<!-- Email -->
											<div class="form-group">
												<label for="email">Email</label>
												<input id="email" class="form-control" type="email" placeholder="Your email">
											</div>
											<!-- End Email -->
										</div>					
										<div class="col-sm-6 mb-3">		

											<!-- Password -->
											<div class="form-group">
												<label for="password">Password</label>
												<input id="password" class="form-control" type="password" placeholder="Enter your password">
											</div>
											<!-- End Password -->
										</div>					
									</div>
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="button" class="btn btn-primary">Save changes</button>
						</div>
					</form>
					<!-- End Create Account Form -->
				</div>
			</div>
		</div>
		<!-- End Large Size -->
		 
		<!-- Vertically Centered Modals -->
		<div class="modal fade" id="exampleModalCenter1" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Update Profile Information </h5>
                        <i class="fas fa-plus" style="margin-left: 5px;"></i>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('update.account', $account->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-body">                            

							<!-- Last Name -->
							<div class="form-group">
								<label for="fullName">Lastname</label>
								<input id="fullName" name="lastname" class="form-control" type="text" placeholder="Your last name" value="{{$account->lastname}}"required>
							</div>
							<!-- End Last Name -->
							<!-- First Name -->
							<div class="form-group">
								<label for="fullName">Firstname</label>
								<input id="fullName" name="firstname" class="form-control" type="text" placeholder="Your first name" value="{{$account->firstname}}" required>
							</div>
							<!-- End First Name -->
							<!-- ID -->
							<div class="form-group">
								<label for="email">ID</label>
								<input id="email" name="id" class="form-control" type="text" placeholder="Your id" value="{{$account->accountid}}"required>
							</div>
							<!-- End ID -->
							<!-- Email -->
							<div class="form-group">
								<label for="email">Email</label>
								<input id="email" name="email" class="form-control" type="email" placeholder="Your email" value="{{$account->email}}" required>
							</div>
							<!-- End Email -->
									
							<!-- Photo -->
							<div class="form-group">
								<label for="fullName">Photo</label><br>
								<input type="file" id="file-input" name="file-inputs" accept="image/*">		
							</div>
							<!-- End Photo -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    
                    </form>
				</div>
			</div>
		</div>
		<!-- End Vertically Centered Modals -->
		<!-- Vertically Centered Modals -->
		<div class="modal fade" id="exampleModalCenter0" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Update Account Password </h5>
                        <i class="fas fa-plus" style="margin-left: 5px;"></i>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('update.accountpassword', $account->id) }}" method="POST"  >
                        @csrf
                        <div class="modal-body">                           
			
						<!-- Password -->
						<div class="form-group">
							<label for="password">Password</label>
							<input id="password" name="password" class="form-control" type="password" placeholder="Enter your password">
						</div>
						<!-- End Password -->

						<!-- Password -->
						<div class="form-group">
							<label for="password">Confirm Password</label>
							<input id="password" name="confirmpassword" class="form-control" type="password" placeholder="Enter your password">
						</div>
						<!-- End Password -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    
                    </form>
				</div>
			</div>
		</div>
		<!-- End Vertically Centered Modals -->
		<!-- Global Vendor -->
		<script src="{{ asset('assets/vendor/jquery/dist/jquery.min.js')}}"></script>
		<script src="{{ asset('assets/vendor/jquery-migrate/jquery-migrate.min.js')}}"></script>
		<script src="{{ asset('assets/vendor/popper.js/dist/umd/popper.min.js')}}"></script>
		<script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.min.js')}}"></script>

		<!-- Plugins -->
		<script src="{{ asset('assets/vendor/malihu-custom-scrollbar-plugin/jquery.mCustomScrollbar.concat.min.js')}}"></script>
		<script src="{{ asset('assets/vendor/chart.js/dist/Chart.min.js')}}"></script>
		<script src="{{ asset('assets/vendor/chartjs-plugin-style/dist/chartjs-plugin-style.min.js')}}"></script>

		<!-- Initialization  -->
		<script src="{{ asset('assets/js/sidebar-nav.js')}}"></script>
		<script src="{{ asset('assets/js/main.js')}}"></script>

		<script src="{{ asset('assets/js/charts/area-chart.js')}}"></script>
		<script src="{{ asset('assets/js/charts/area-chart-small.js')}}"></script>
		<script src="{{ asset('assets/js/charts/doughnut-chart.js')}}"></script>
		<!-- Bootstrap 5 JS -->
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

	</body>
	<!-- End Body -->
</html>