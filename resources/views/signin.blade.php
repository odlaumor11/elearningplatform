<!DOCTYPE html>
<html lang="en" class="no-js">
	<!-- Head -->
	<head>
		<title>Log In | e-Learning Platform</title>

		<!-- Meta -->
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
		<meta http-equiv="x-ua-compatible" content="ie=edge">

		<!-- Favicon -->
		<link rel="shortcut icon" href="favicon.png" type="image/x-icon">

		<!--  Social tags -->
		<meta name="keywords" content="Awesome Dashboard UI Kit, Bootstrap, Template, Theme, Freebies, MIT license, Free, Download">
		<meta name="description" content="Awesome Dashboard UI Kit crafted by Htmlstream">
		<meta name="author" content="htmlstream.com">

		<!-- Schema.org -->
		<meta itemprop="name" content="Awesome Dashboard UI Kit">
		<meta itemprop="description" content="Awesome Dashboard UI Kit crafted by Htmlstream">
		<meta itemprop="image" content="{{ asset('assets/img-temp/aduik-preview.png')}}">

		<!-- Twitter Card -->
		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:site" content="@htmlstream">
		<meta name="twitter:title" content="Awesome Dashboard UI Kit">
		<meta name="twitter:description" content="Awesome Dashboard UI Kit crafted by Htmlstream">
		<meta name="twitter:creator" content="@htmlstream">
		<meta name="twitter:image" content="{{ asset('assets/img-temp/aduik-preview.png')}}">

		<!-- Open Graph -->
		<meta property="og:type" content="website">
		<meta property="og:site_name" content="Htmlstream">
		<meta property="og:title" content="Awesome Dashboard UI Kit">
		<meta property="og:description" content="Awesome Dashboard UI Kit crafted by Htmlstream">
		<meta property="og:url" content="https://htmlstream.com/preview/awesome-dashboard-ui-kit/">
		<meta property="og:locale" content="en_US">
		<meta property="og:image" content="{{ asset('assets/img-temp/aduik-preview.png')}}">
		<meta property="og:image:secure_url" content="{{ asset('assets/img-temp/aduik-preview.png')}}">

		<!-- Web Fonts -->
		<link href="//fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">

		<!-- Components Vendor Styles -->
		<link rel="stylesheet" href="{{ asset('assets/vendor/themify-icons/themify-icons.css')}}">

		<!-- Theme Styles -->
		<link rel="stylesheet" href="{{ asset('assets/css/theme.css')}}">
	</head>
	<!-- End Head -->

	<!-- Body -->
	<body>
		<!-- Main -->
		<main class="d-flex flex-column u-hero u-hero--end mnh-100vh" style="background-image: url({{ asset('assets/img-temp/bg/bg-1.png);')}}">
			<div class="container py-11 my-auto">
				<div class="row align-items-center">
					<div class="col-md-6 col-lg-5 offset-lg-1 mb-4 mb-md-0">
						<!-- Card -->
						<div class="card">
							<!-- Card Body -->
							<div class="card-body p-4 p-lg-7">
								<h2 class="text-center mb-4">Sign in</h2>

								@if(session('error'))
									<div class="alert alert-danger-soft fade show" role="alert">
										<span class="alert-icon ti-alert mr-3"></span>
										<strong>{{ session('error') }}</strong>
									</div>  
								@endif    
								<!-- Sign in Form -->
								<form action="{{ route('signin') }}" method="GET">
								@csrf
									<!-- Email -->
									<div class="form-group">
										<label for="email">Email</label>
										<input id="email" class="form-control" name="email" type="email" placeholder="Your email">
									</div>
									<!-- End Email -->

									<!-- Password -->
									<div class="form-group">
										<label for="password">Password</label>
										<input id="password" class="form-control" name="password" type="password" placeholder="Enter your password">
									</div>
									<!-- End Password -->

									<div class="d-flex align-items-center justify-content-between my-4">
										<!-- Remember -->
										<div class="custom-control custom-checkbox">
											<input id="rememberMe" class="custom-control-input" type="checkbox">
											<label class="custom-control-label text-dark" for="rememberMe">Remember me</label>
										</div>
										<!-- End Remember -->

										<a class="font-weight-semi-bold" href="account-password-recover.html">Forgot password?</a>
									</div>

									<button type="submit" class="btn btn-block btn-wide btn-primary text-uppercase">Sign In</button>

									<p class="text-center mb-0">
										Don’t have an account?
										<a class="font-weight-semi-bold" href="{{route('signup')}}">Sign up here</a>
									</p>
								</form>
								<!-- End Sign in Form -->
							</div>
							<!-- End Card Body -->
						</div>
						<!-- End Card -->
					</div>

					<div class="col-md-6 col-lg-5 offset-lg-1">

                        <footer class="blockquote-footer text-center">
                            <img class="u-avatar-bg img-fluid rounded-circle mr-auto" src="{{ asset('images/cnhs.jpeg')}}" alt="User Profile" style="width: 120px; height: 120px;" display="block;"   margin-left: auto;
    margin-right: auto;>
                        </footer>
						<!-- <br class="d-none d-md-block"> -->
						<h1 class="h1">Calingatngan National&nbsp;High&nbsp;School</h1>
                        <p class="font-weight-semi-bold text-primary mb-5">School ID: 0989898</p>

						<!-- Benefits -->
						<ul class="list-unstyled mb-11">
							<!-- Benefit -->
							<li class="mb-4">
								<div class="media align-items-center">
									<!-- <div class="u-icon u-icon-sm rounded-circle bg-white text-primary mr-3">
										<span class="ti-lock"></span>
									</div> -->

									<div class="media-body">
										<p class="text-dark mb-0">National High School is a government-run secondary school that offers the complete high school program, including both Junior High School (Grades 7-10) and Senior High School (Grades 11-12). These schools are typically large, serving a wide geographic area and a large student population. They often have a structured organization and a hierarchy, with more rigidly defined roles for staff.</p>
									</div>
								</div>
							</li>
							<!-- End Benefit -->

							<!-- Benefit -->
							<!-- <li class="mb-4">
								<div class="media align-items-center">
									<div class="u-icon u-icon-sm rounded-circle bg-white text-primary mr-3">
										<span class="ti-briefcase"></span>
									</div>

									<div class="media-body">
										<p class="text-dark mb-0">Marketers/advertisers usually focus their efforts on the people responsible for making</p>
									</div>
								</div>
							</li> -->
							<!-- End Benefit -->

							<!-- Benefit -->
							<!-- <li class="mb-4">
								<div class="media align-items-center">
									<div class="u-icon u-icon-sm rounded-circle bg-white text-primary mr-3">
										<span class="ti-cup"></span>
									</div>

									<div class="media-body">
										<p class="text-dark mb-0">You have finished building your own website. You have introduced your company</p>
									</div>
								</div>
							</li> -->
							<!-- End Benefit -->
						</ul>
						<!-- End Benefits -->
                        
					</div>
				</div>
			</div>

			<!-- Footer -->
			<footer class="u-footer mt-auto">
				<div class="container">
					<div class="d-md-flex align-items-md-center text-center text-md-left text-muted">
						<!-- Footer Menu -->
						<ul class="list-inline mb-3 mb-md-0">
							<li class="list-inline-item mr-4">
								<a class="text-muted" href="#" target="_blank">e-Learning Platform</a>
							</li>
							<li class="list-inline-item">
								<a class="text-muted" href="#" target="_blank">CNHS</a>
							</li>
						</ul>
						<!-- End Footer Menu -->

						<!-- Copyright -->
						<span class="text-muted ml-auto">&copy; 2025 <a class="text-muted" target="_blank">LMS</a>. All Rights Reserved.</span>
						<!-- End Copyright -->
					</div>
				</div>
			</footer>
			<!-- End Footer -->
		</main>
		<!-- End Main -->
	</body>
	<!-- End Body -->
</html>