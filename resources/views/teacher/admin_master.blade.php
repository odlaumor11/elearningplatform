<!DOCTYPE html>
<html lang="en" class="no-js">
	<!-- Head -->
	<head>
		<title>CNHS | e-Learning</title>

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
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
		<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

  <style>
        .content-viewer {
            display: none;
            margin-top: 20px;
            padding: 15px;
            border: 1px solid #ccc;
            background-color: #f8f8f8;
        }
  body { font-family: system-ui, -apple-system, Segoe UI, Roboto, Arial, sans-serif; }
  .picker {
    border: 2px solid #9aa0a6;
    border-radius: 6px;
    padding: 8px 10px;
    max-width: 900px;
  }
  .picker__title {
    display: flex;
    align-items: center;
    gap: 8px;
    font-size: 14px;
    color: #333;
    margin-bottom: 6px;
  }
  .picker__title .clip { font-size: 16px; }
  .picker__create {
    margin-left: auto;
    font-family: inherit;
    font-size: 14px;
    background: none;
    border: none;
    padding: 0;
    color: #1a73e8;
    cursor: pointer;
  }
  .picker__create::before { content: "[ "; color: #333; }
  .picker__create::after  { content: " ]"; color: #333; }

  .picker__box {
    border: 2px solid #555;
    border-radius: 4px;
    padding: 6px;
  }
  /* The listbox itself */
  select {
    width: 100%;
    height: 180px;           /* creates the scrollbar like the screenshot */
    border: none;            /* border comes from .picker__box */
    outline: none;
    font-family: Consolas, "Courier New", monospace;
    font-size: 14px;
    background: white;
  }
  /* Make selected option look like the blue highlight */
  option:checked {
    background: #1a73e8 linear-gradient(0deg,#1a73e8,#1a73e8);
    color: #fff;
  }
  /* Indent options under the group to mimic tree look */
  optgroup { font-weight: 600; }
  optgroup option { padding-left: 18px; }
</style>
	</head>
	<!-- End Head -->

	<!-- Body -->
	<body>

		@include('teacher.body.header')
		<!-- Main -->
		<main class="u-main">
		
		@include('teacher.body.sidebar')
		@include('teacher.body.footer')


	
		
		<!-- Vertically Centered Modals -->
		<div class="modal fade" id="exampleModalCenter" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Subject </h5>
                        <i class="fas fa-plus" style="margin-left: 5px;"></i>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('insert.subject', $account->id) }}" method="POST"  >
                        @csrf
                        <div class="modal-body">
                            
                            <!-- Title -->
                            <div class="form-group row align-items-center">
                                <label for="title" class="col-md-3 col-form-label" style="white-space: nowrap;">Title</label>
                                <div class="col-md-9">
                                    <input id="title" name="title" class="form-control" type="text" placeholder="Title">
                                </div>
                            </div>
                            <!-- End Title -->

                            <!-- Description -->
                            <div class="form-group row align-items-center">
                                <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Description</label>
                                <div class="col-md-9">
                                    <input id="description" name="description" class="form-control" type="text" placeholder="Description">
                                </div>
                            </div>
                            <!-- End Description -->
                            <!-- Grade -->
                            <div class="form-group row align-items-center">
                                <label for="grade" class="col-md-3 col-form-label" style="white-space: nowrap;">Grade Level</label>
                                <div class="col-md-9">
                                    <select class="form-control" name="grade" required>
                                        <option selected></option>
                                        <option value="Grade 7">Grade 7</option>
                                        <option value="Grade 8">Grade 8</option>
                                        <option value="Grade 9">Grade 9</option>
                                        <option value="Grade 10">Grade 10</option>
                                        <option value="Grade 11">Grade 11</option>
                                        <option value="Grade 12">Grade 12</option>
                                    </select>
                                    <div class="invalid-feedback">
                                        please select grade level
                                    </div>	                            
                                </div>
                            </div>
                            <!-- End Grade -->
                            <!-- Section -->
                            <div class="form-group row align-items-center">
                                <label for="section" class="col-md-3 col-form-label" style="white-space: nowrap;">Section</label>
                                <div class="col-md-9">
                                    <input id="section" name="section" class="form-control" type="text" placeholder="Section">
                                </div>
                            </div>
                            <!-- End Section -->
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
								<input type="file" id="file-input" name="file-inputs" accept="image/*" value="{{$account->photo}}">		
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
		<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
		<script src="https://cdnjs.cloudflare.com/ajax/libs/inputmask/5.0.8/inputmask.min.js"></script>
		<script src="https://unpkg.com/mammoth/mammoth.browser.min.js"></script>
<script src="https://kit.fontawesome.com/your-pro-kit.js" crossorigin="anonymous"></script>



	</body>
	<!-- End Body -->
</html>