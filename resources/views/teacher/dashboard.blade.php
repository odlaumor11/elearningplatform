@extends('teacher.admin_master')

@section('teacher')

				<!-- Content Body -->
				<div class="u-body">
					<!-- Doughnut Chart -->
					<div class="row">
						
						@foreach($subjectspub as $subject) 
						<!-- Card Image -->
						<div class="col-md-6 col-xl-3 mb-5">
							<!-- Card -->
							<div class="card">
								
								@foreach($settings as $set) 
								@if($subject->id == $set->sid)
								@if($set->image == "none")
								<img class="card-img-top" src="{{asset('assets/img-temp/500x280/cnhs.jpeg')}}" alt="Card image cap">
								@else
								<img class="card-img-top" src="{{asset($set->image)}}" alt="Card image cap">
								@endif
								@endif
								@endforeach
								<!-- Card Body -->
								<div class="card-body">
								<h3 class="card-title">{{$subject->title}}</h3>
								<h5 class="card-subtitle text-muted text-uppercase">{{$subject->description}}</h5>
								<h6 class="card-subtitle text-muted">{{$subject->grade}} - {{$subject->section}}</h6>
								
								<a class="btn btn-primary" href="{{route('teachersubject',['uid' => $account->id, 'sid' => $subject->id])}}">View</a>
								</div>
								<!-- End Card Body -->
							</div>
							<!-- End Card -->
						</div>
						<!-- End Card Image -->
						@endforeach
						 
					</div>
				</div>
				<!-- End Content Body -->

		</main>
		<!-- End Main -->
@endsection