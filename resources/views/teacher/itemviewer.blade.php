@extends('teacher.admin_master')

@section('teacher')
<style>
        h1 {
            font-size: 24px;
        }
        .assignment-details, .submission-info, .dates-table {
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            text-align: left;
            padding: 8px;
        }
        .nav-buttons-justify {
            display: flex;
            justify-content: space-between;
        }
        .nav-buttons-right {
            display: flex;
            justify-content: right;
        }
    </style>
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
					<!-- Doughnut Chart -->
					<div class="row">                        
                        <!-- Card with Tabs -->
                        <div class="col-lg-12 mb-5">
                            
                
                            <!-- Card -->
                            <div class="card h-100">
                                <div class="d-flex" style="padding-left: 15px; padding-top: 15px;">
                                    <a href="{{route('teachersubject',['uid' => $account->id, 'sid' => $subject->id])}}">
                                    <h3 style="margin: 0;">{{ $subject->title }}</h3>
                                    <h4 style="color: #666; text-transform: uppercase; margin-top: 4px;">
                                        {{ $subject->description }}
                                    </h4>
                                    </a>
                                </div>
                                <div style="padding-left: 15px;">
                                    <h6 class="card-subtitle text-muted">{{$subject->grade}} - {{$subject->section}}</h6>                
                                </div>
                                <!-- Card Header -->
                                <header class="card-header card-header-with-tabs">
                                <h2 class="h4 card-header-title">  </h2><h4>  </h4>
                                <!-- End Card Tabs -->
                                </header>
                                <!-- End Card Header -->

                                <!-- Card Body -->
                                <div class="card-body py-0">
                                    
					                <div class="row">                        

                                        <div class="col-lg-12 mb-5">
                                            
                                            @if($moduleitem->itemtype == "Assignment")
                                                @include('teacher.viewerassignment')
                                            @elseif($moduleitem->itemtype == "Discussion")
                                                @include('teacher.viewerdiscussion')
                                            @elseif($moduleitem->itemtype == "File")
                                                @include('teacher.viewerfile')
                                            @elseif($moduleitem->itemtype == "Quiz")
                                                @include('teacher.viewerquiz')
                                            @endif
                                            <div class="nav-buttons-justify">
                                                <div class="d-flex justify-content-end">
                                                    
                                                @if($prevnext['currentno'] != $prevnext['startno'])
                                                    <a class="btn btn-grey" href="{{route('view.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $prevnext['previd']])}}" style="display: flex; align-items: center;" >
                                                    &lt; Previous
                                                    </a>
                                                @endif
                                                </div>  
                                                <div class="d-flex justify-content-end">
                                                    
                                                @if($prevnext['currentno'] != $prevnext['lastno'])
                                                    <a class="btn btn-grey" href="{{route('view.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $prevnext['nextid']])}}" style="display: flex; align-items: center;">
                                                    Next &gt;
                                                    </a>
                                                @endif
                                                </div>  
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <!-- End Card Body -->

                            </div>
                            <!-- End Card -->
                        </div>
                        <!-- End Card with Tabs -->
					</div>
				</div>
				<!-- End Content Body -->

		</main>
		<!-- End Main -->
@endsection