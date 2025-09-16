@extends('student.admin_master')

@section('student')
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
                                    <a href="{{route('studentsubject',['uid' => $account->id, 'sid' => $subject->id])}}">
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

                                        @if($moduleitem->itemtype != "Assignment")
                                        <div class="col-lg-12 mb-5">
                                        @else
                                        <div class="col-lg-8 mb-5">
                                        @endif
                                            
                                            @if($moduleitem->itemtype == "Assignment")
                                                @include('student.viewerassignment')
                                            @elseif($moduleitem->itemtype == "Discussion")
                                                @include('student.viewerdiscussion')
                                            @elseif($moduleitem->itemtype == "File")
                                                @include('student.viewerfile')
                                            @elseif($moduleitem->itemtype == "Quiz")
                                                @include('student.viewerquiz')
                                            @endif
                                            <div class="nav-buttons-justify">
                                                <div class="d-flex justify-content-end">
                                                    
                                                @if($prevnext['currentno'] != $prevnext['startno'])
                                                    <a class="btn btn-grey" href="{{route('studentview.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $prevnext['previd']])}}" style="display: flex; align-items: center;" >
                                                    &lt; Previous
                                                    </a>
                                                @endif
                                                </div>  
                                                <div class="d-flex justify-content-end">
                                                    
                                                @if($prevnext['currentno'] != $prevnext['lastno'])
                                                    <a class="btn btn-grey" href="{{route('studentview.moduleitem',['uid' => $account->id, 'sid' => $subject->id,'iid' => $prevnext['nextid']])}}" style="display: flex; align-items: center;">
                                                    Next &gt;
                                                    </a>
                                                @endif
                                                </div>  
                                            </div>
                                        </div>
                                        
                                        @if($moduleitem->itemtype == "Assignment")
                                        <div class="col-lg-4 mb-5">
                                            
                                            <div style="font-family: Arial, sans-serif; max-width: 300px;">
                                                <h4>Submission</h4>
                                                <div style="border-top: 1px solid #ddd; padding-top: 8px;">
                                                    @if($assignment_submissions_count > 0)                                                    
                                                    <p style="margin: 0; color: #2e7d32; font-weight: bold;">✓ Submitted!</p>
                                                    @else              
                                                    <p style="margin: 0; font-weight: bold;">No Submitted!</p>
                                                    @endif
                                                    @foreach($assignment_submissions as $sub)
                                                    <p style="margin: 0; color: #555;">{{ \Carbon\Carbon::parse($sub->created_at)->format('M j, Y g:i A') }}</p>
                                                    <p style="margin: 4px 0 0;">
                                                    <a href="{{ asset($sub->path)}}" download style="color: #1a73e8; text-decoration: none;">{{$sub->filename}}</a>
                                                    </p>
                                                    @endforeach
                                                </div>
                                            </div>
                                        </div>
                                        @endif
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
<!-- Add Item Modal -->
		<div class="modal fade" id="submitAssignmentModal" tabindex="-1" aria-labelledby="submitAssignmentModal" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
				
				<div class="modal-header">
					<h5 class="modal-title" id="submitAssignmentModal">Upload File</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form class="needs-validation" action="{{ route('assignment.submit', ['uid' => $account->id, 'sid' => $subject->id]) }}" method="POST" enctype="multipart/form-data">
				@csrf
					<div class="modal-body">					
						<div class="mb-3">		
                            @if($moduleitem->itemtype == "Assignment")			
							    <input type="text" name="assid" value="{{$assignments->id}}" class="form-control" id="moduleid" placeholder="Enter item title">
                            @endif						</div>
						<div class="mb-3">							

							<div id="fileViewer" class="content-viewer">
								
								<div class="picker" role="group" aria-label="Associate files with module">
									
											
									<div class="mb-3" id="itemShow3" style="display: block;">	
										<div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">
										<label for="itemType" class="form-label" style="white-space: nowrap;">
											Files:</label>
										<input type="file" id="name3" name="file-inputs">		
										</div>
									</div>
								</div>
							</div>

						</div>
					</div>
					
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary">Submit Assignment</button>
					</div>
				</form>
				
				</div>
			</div>
		</div>