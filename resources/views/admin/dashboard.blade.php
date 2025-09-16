@extends('admin.admin_master')

@section('admin')

				<!-- Content Body -->
				<div class="u-body">
					<!-- Doughnut Chart -->
					<div class="row">
					<div class="col-sm-6 col-xl-3 mb-5">
							<!-- Card -->
							<div class="card">
								<!-- Card Body -->
								<div class="card-body">
									<!-- Chart with Info -->
									<div class="media align-items-center py-2">
										<!-- Chart with Info - Info -->
										<div class="media-body">
											<h5 class="h5 text-muted mb-2">Admin</h5>
											<span class="h2 font-weight-normal mb-0">{{$admincount}}</span>
										</div>
										<!-- End Chart with Info - Info -->

									</div>
									<!-- End Chart with Info -->
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>
						<div class="col-sm-6 col-xl-3 mb-5">
							<!-- Card -->
							<div class="card">
								<!-- Card Body -->
								<div class="card-body">
									<!-- Chart with Info -->
									<div class="media align-items-center py-2">
										<!-- Chart with Info - Info -->
										<div class="media-body">
											<h5 class="h5 text-muted mb-2">Teacher</h5>
											<span class="h2 font-weight-normal mb-0">{{$teachercount}}</span>
										</div>
										<!-- End Chart with Info - Info -->

									</div>
									<!-- End Chart with Info -->
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>

						<div class="col-sm-6 col-xl-3 mb-5">
							<!-- Card -->
							<div class="card">
								<!-- Card Body -->
								<div class="card-body">
									<!-- Chart with Info -->
									<div class="media align-items-center py-2">
										<!-- Chart with Info - Info -->
										<div class="media-body">
											<h5 class="h5 text-muted mb-2">Students</h5>
											<span class="h2 font-weight-normal mb-0">{{$studentcount}}</span>
										</div>
										<!-- End Chart with Info - Info -->
									</div>
									<!-- End Chart with Info -->
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>

						<div class="col-sm-6 col-xl-3 mb-5">
							<!-- Card -->
							<div class="card">
								<!-- Card Body -->
								<div class="card-body">
									<!-- Chart with Info -->
									<div class="media align-items-center py-2">
										<!-- Chart with Info - Info -->
										<div class="media-body">
											<h5 class="h5 text-muted mb-2">Subjects</h5>
											<span class="h2 font-weight-normal mb-0">{{$subjectscount}}</span>
										</div>
										<!-- End Chart with Info - Info -->
									</div>
									<!-- End Chart with Info -->
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>
					</div>
				</div>
				<!-- End Content Body -->

		</main>
		<!-- End Main -->
@endsection