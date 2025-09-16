@extends('student.admin_master')

@section('student')

				<!-- Content Body -->
				<div class="u-body">
					<div class="row">

					    <!-- Card -->
                        <div class="card col-lg-12 mb-5">
						
							@if(session('success'))
								<div class="alert alert-success-soft fade show" role="alert">
									<span class="alert-icon ti-alert mr-3"></span>
									<strong>{{ session('success') }}</strong>
								</div>  
								 
							@endif    
							@if(session('info'))
								<div class="alert alert-info-soft fade show" role="alert">
									<span class="alert-icon ti-alert mr-3"></span>
									<strong>{{ session('info') }}</strong>
								</div>    
							@endif    
                            <!-- Card Header -->
                            <header class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <h2 class="h4 card-header-title">My Enrolled Subjects</h2>
                                <a class="btn btn-primary" data-toggle="modal" href="#exampleModalCenter" style="display: flex; align-items: center;">
                                    <i class="fas fa-plus" style="margin-right: 5px;"></i> Enroll Subject
                                </a>
                            </header>
                            <!-- End Card Header -->
						</div>

						@foreach($studsubjects as $subject) 
						
						@foreach($subjects as $sub) 
						@if($subject->subid == $sub->id)
						<!-- Card Image -->
						<div class="col-md-6 col-xl-3 mb-5">
							<!-- Card -->
							<div class="card">
								
								@foreach($settings as $set) 
								@if($sub->id == $set->sid)
								@if($set->image == "none")
								<img class="card-img-top" src="{{asset('assets/img-temp/500x280/cnhs.jpeg')}}" alt="Card image cap">
								@else
								<img class="card-img-top" src="{{asset($set->image)}}" alt="Card image cap">
								@endif
								@endif
								@endforeach
								<!-- Card Body -->
								<div class="card-body">
								<h3 class="card-title">{{$sub->title}}</h3>
								<h5 class="card-subtitle text-muted text-uppercase">{{$sub->description}}</h5>
								<h6 class="card-subtitle text-muted">{{$sub->grade}} - {{$sub->section}}</h6>
								
								<a class="btn btn-primary" href="{{route('studentsubject',['uid' => $account->id, 'sid' => $sub->id])}}">View</a>
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>
						<!-- End Card Image -->
						@endif
						@endforeach
						@endforeach
					</div>
				</div>
				<!-- End Content Body -->

		</main>
		<!-- End Main -->
@endsection