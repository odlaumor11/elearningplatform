@extends('student.admin_master')

@section('student')

				<!-- Content Body -->
				<div class="u-body">
					<!-- Doughnut Chart -->
					<div class="row">
                        <!-- Card with Tabs -->
                        <div class="col-lg-12 mb-5">

                            <!-- Card -->
                            <div class="card h-100">
                                <div class="d-flex" style="padding-left: 15px; padding-top: 15px;">
                                    <h3 class="card-title mb-0">{{$subject->title}}</h3>
                                    <h4 class="card-subtitle text-muted text-uppercase mb-0" style="padding-left: 15px;padding-top: 4px;">{{$subject->description}}</h4>
                                </div>
                                <div style="padding-left: 15px;">
                                    <h6 class="card-subtitle text-muted">{{$subject->grade}} - {{$subject->section}}</h6>                
                                </div>
                                
                                <!-- Card Header -->
                                <header class="card-header card-header-with-tabs">
                                <h2 class="h4 card-header-title">  </h2><h4>  </h4>
                            
                                <!-- Card Tabs -->
                                <ul id="panelTabs1" class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">                        
                                    <a id="panelTabInvoker1-3" class="nav-link active" href="#panelTab1-1" role="tab" aria-controls="panelTabs1" aria-selected="true"
                                        data-toggle="pill">Modules</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-2" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Assignments</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-3" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Quizzes</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-4" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Files</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-5" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Discussions</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-6" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">People</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-7" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Grades</a>
                                    </li>
                                    
                                </ul>
                                <!-- End Card Tabs -->
                                </header>
                                <!-- End Card Header -->

                                <!-- Card Body -->
                                <div class="card-body py-0">
                                    <div class="tab-content" style="padding-bottom: 20px;">
                                                                                                    
                                        <div id="panelTab1-1" class="tab-pane fade show active" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
		                                @include('student.module')
                                        </div>


                                        <div id="panelTab1-2" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-1">
                                        <!-- <h5 class="card-title">Assignments</h5>
                                        <p class="card-text">There is no content available</p> -->
                                        
		                                @include('student.assignment')
                                        </div>

                                        <div id="panelTab1-3" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-2">
                                        <!-- <h5 class="card-title">Quizzes</h5>
                                        <p class="card-text">There is no content available</p> -->

                                        
		                                @include('student.quiz')
                                        </div>

                                        <div id="panelTab1-4" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                        <!-- <h5 class="card-title">Files</h5>
                                        <p class="card-text">There is no content available</p> -->

                                        
		                                @include('student.file')
                                        </div>
                                        
                                        <div id="panelTab1-5" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                        <!-- <h5 class="card-title">Discussions</h5>
                                        <p class="card-text">There is no content available</p> -->
                                        
		                                @include('student.discussion')
                                        </div>

                                        <div id="panelTab1-6" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                        <h5 class="card-title">People</h5>                                        
                                                <!-- Card -->
                                        <div class="card mb-5">
                                            <!-- Card Header -->
                                            <header class="card-header">
                                                <h2 class="h4 card-header-title">People list</h2>
                                            </header>
                                            <!-- End Card Header -->

                                            <!-- Crad Body -->
                                        <div class="card-body pt-0">
                                            <!-- Table -->
                                            <div class="table-responsive">
                                                <table class="table table-hover mb-0">
                                                    <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>
                                                        <th>Role</th>
                                                        <th>Status</th>
                                                    </tr>
                                                    </thead>

                                                    <tbody>
                                                    <tr>
                                                        <td class="font-weight-semi-bold">1</td>
                                                                                                         
                                                        <td class="font-weight-semi-bold">
                                                            <div class="media align-items-center">    
                                                                @if($teacher->photo == "none")
                                                                    <img class="u-avatar-xs rounded-circle mr-3" src="{{asset('assets/img-temp/avatars/user-unknown.jpg')}}" alt="Image description">
                                                                @else
                                                                    <img class="u-avatar-xs rounded-circle mr-3" src="{{asset($teacher->photo)}}" alt="Image description">
                                                                @endif
                                                                <span class="media-body">{{$teacher->lastname}}, {{$teacher->firstname}}</span>
                                                            </div>
                                                        </td>
                                                        <td class="font-weight-semi-bold">{{$teacher->accounttype}}</td>
                                                        <td class="font-weight-semi-bold">{{$teacher->status}}</td>
                                                    </tr>
                                                    @php($i = 2)
                                                    @foreach($student as $stud) 
                                                    @foreach($accounts as $acc)
                                                    @if($stud->studid == $acc->id)
                                                    <tr>
                                                        
                                                        <td class="font-weight-semi-bold">{{ $i++ }}</td>                                                        
                                                        <td class="font-weight-semi-bold">
                                                            <div class="media align-items-center">

                                                            @if($acc->photo == "none")
                                                                <img class="u-avatar-xs rounded-circle mr-3" src="{{asset('assets/img-temp/avatars/user-unknown.jpg')}}" alt="Image description">
                                                            @else
                                                                <img class="u-avatar-xs rounded-circle mr-3" src="{{asset($acc->photo)}}" alt="Image description">
                                                            @endif
                                                            <span class="media-body">{{$acc->lastname}}, {{$acc->firstname}}</span>
                                                            </div>
                                                        </td>
                                                        <td class="font-weight-semi-bold">{{$acc->accounttype}}</td>
                                                        <td class="font-weight-semi-bold">{{$acc->status}}</td>
                                                    </tr>
                                                    @endif
                                                    @endforeach
                                                    @endforeach
                                                    </tbody>
                                                </table>
                                            </div>
                                            <!-- End Table -->
                                        </div>
                                            <!-- Crad Body -->
                                        </div>
                                                <!-- End Card -->
                                        </div>
                                                              
                                        <div id="panelTab1-7" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                        <h5 class="card-title">Grades</h5>
                                        <p class="card-text">There is no content available</p>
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
