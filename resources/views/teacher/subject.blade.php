@extends('teacher.admin_master')

@section('teacher')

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
                            
                                <!-- Card Tabs -->
                                <ul id="panelTabs1" class="nav nav-tabs card-header-tabs" role="tablist">
                                    <li class="nav-item">                        
                                    <a id="panelTabInvoker1-1" class="nav-link active" href="#panelTab1-1" role="tab" aria-controls="panelTabs1" aria-selected="true"
                                        data-toggle="pill">Modules</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-2" class="nav-link" href="#panelTab1-2" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Assignments</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-3" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Quizzes</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-4" class="nav-link" href="#panelTab1-4" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Files</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-5" class="nav-link" href="#panelTab1-5" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Discussions</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-6" class="nav-link" href="#panelTab1-6" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">People</a>
                                    </li>
                                    <li class="nav-item">
                                    <a id="panelTabInvoker1-7" class="nav-link" href="#panelTab1-7" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Grades</a>
                                    </li>
                                    
                                    <li class="nav-item">         
                                    <a id="panelTabInvoker1-8" class="nav-link" href="#panelTab1-8" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                        data-toggle="pill">Settings</a>
                                    </li>
                                </ul>
                                <!-- End Card Tabs -->
                                </header>
                                <!-- End Card Header -->

                                <!-- Card Body -->
                                <div class="card-body py-0">
                                    <div class="tab-content" style="padding-bottom: 20px;">
                                                                   
                                        <div id="panelTab1-1" class="tab-pane fade show active" role="tabpanel" aria-labelledby="panelTabInvoker1-1">
                                        <!-- <h5 class="card-title">Module</h5>
                                        <p class="card-text">There is no content available</p> -->

		                                @include('teacher.module')
                                        </div>

                                        <div id="panelTab1-2" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-1">
                                        <!-- <h5 class="card-title">Assignments</h5>
                                        <p class="card-text">There is no content available</p> -->
                                        
		                                @include('teacher.assignment')
                                        </div>

                                        <div id="panelTab1-3" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-2">
                                        <!-- <h5 class="card-title">Quizzes</h5>
                                        <p class="card-text">There is no content available</p> -->

                                        
		                                @include('teacher.quiz')
                                        </div>

                                        <div id="panelTab1-4" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                        <!-- <h5 class="card-title">Files</h5>
                                        <p class="card-text">There is no content available</p> -->

                                        
		                                @include('teacher.file')
                                        </div>
                                        
                                        <div id="panelTab1-5" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                        <!-- <h5 class="card-title">Discussions</h5>
                                        <p class="card-text">There is no content available</p> -->
                                        
		                                @include('teacher.discussion')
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
                                                                <th>Login ID</th>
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
                                                                <td class="font-weight-semi-bold">{{$teacher->email}}</td>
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
                                                                <td class="font-weight-semi-bold">{{$acc->email}}</td>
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
                                                                                    
                                        <div id="panelTab1-8" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-1">
                                        <h5 class="card-title">Settings</h5>
                                        <p class="card-text">Course Details</p>    
                                           
                                            <form class="needs-validation" action="{{ route('update.settings', $setting->id) }}" method="POST" enctype="multipart/form-data">
                                            @csrf 
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Title</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        <input id="title" name="title" class="form-control" type="text" placeholder="Title" value="{{$subject->title}}" required>
                                                    </div>
                                                </div>
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Description</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        <input id="description" name="description" class="form-control" type="text" placeholder="Description" value="{{$subject->description}}" required>
                                                    </div>
                                                </div>                                            
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Grade Level</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        <select class="form-control" name="grade" required>
                                                            @if($subject->grade == "Grade 7")
                                                            <option value="Grade 7" selected>Grade 7</option>
                                                            @else
                                                            <option value="Grade 7">Grade 7</option>
                                                            @endif
                                                            @if($subject->grade == "Grade 8")
                                                            <option value="Grade 8" selected>Grade 8</option>
                                                            @else
                                                            <option value="Grade 8">Grade 8</option>
                                                            @endif
                                                            @if($subject->grade == "Grade 9")
                                                            <option value="Grade 9" selected>Grade 9</option>
                                                            @else
                                                            <option value="Grade 9">Grade 9</option>
                                                            @endif
                                                            @if($subject->grade == "Grade 10")
                                                            <option value="Grade 10" selected>Grade 10</option>
                                                            @else
                                                            <option value="Grade 10">Grade 10</option>
                                                            @endif
                                                            @if($subject->grade == "Grade 11")
                                                            <option value="Grade 11" selected>Grade 11</option>
                                                            @else
                                                            <option value="Grade 11">Grade 11</option>
                                                            @endif
                                                            @if($subject->grade == "Grade 12")
                                                            <option value="Grade 12" selected>Grade 12</option>
                                                            @else
                                                            <option value="Grade 12">Grade 12</option>
                                                            @endif
                                                        </select>                                        
                                                    </div>
                                                </div>                                            
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Section</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        <input id="section" name="section" class="form-control" type="text" placeholder="Section" value="{{$subject->section}}" required>
                                                    </div>
                                                </div>
                                                <div class="d-flex align-items-start" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Image</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        @if($setting->image == "none")
                                                        <img id="preview" src="{{asset('assets/img-temp/500x280/cnhs.jpeg')}}" alt="Image preview"
                                                            alt="Card image cap" 
                                                            style="max-width: 300px; height: auto; display: block;" />
                                                        @else
                                                        <img id="preview" src="{{asset($setting->image)}}" alt="Image preview"
                                                            alt="Card image cap" 
                                                            style="max-width: 300px; height: auto; display: block;" />
                                                        @endif
                                                        <input type="file" id="file-input" name="file-inputs" accept="image/*">		
                                                        <script>
                                                        document.getElementById('file-input').addEventListener('change', function(event) {
                                                            const file = event.target.files[0]; // Get the selected file
                                                            const preview = document.getElementById('preview');

                                                            if (file) {
                                                                const reader = new FileReader();

                                                                reader.onload = function(e) {
                                                                    preview.src = e.target.result;
                                                                    preview.style.display = 'block'; // Show the image
                                                                }

                                                                reader.readAsDataURL(file); // Convert file to base64 string
                                                            }
                                                        });
                                                        </script>
                                                    </div>
                                                </div>                                            
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Participation</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        <h4 style="padding-top: 10px;">Start</h4>
                                                        <input id="section" name="start" class="form-control" type="date" value="{{$setting->start}}" required>
                                                        <h4 style="padding-top: 10px;">End</h4>
                                                        <input id="section" name="end" class="form-control" type="date" value="{{$setting->end}}" required>

                                                    </div>
                                                </div>                                            
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Join Code</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">                                            
                                                    <h3 style="padding-top: 10px;">{{$setting->code}}</h3>
                                                    </div>
                                                </div>
                                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                                    <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Published</label>
                                                    <div class="col-md-9" style="padding-left: 15px;">
                                                        <select class="form-control" name="publish" required>
                                                            @if($setting->published=="No")
                                                            <option selected value="No">No</option>
                                                            @else
                                                            <option value="No">No</option>
                                                            @endif
                                                            @if($setting->published=="Yes")
                                                            <option selected value="Yes">Yes</option>
                                                            @else
                                                            <option value="Yes">Yes</option>
                                                            @endif
                                                        </select>         
                                                    </div>                                                    
                                                </div>                                            
                                                <div style="text-align: right; padding-top: 15px;">
                                                        <button type="submit" class="btn btn-primary">Update Course Details</button>
                                                </div>
                                            </form>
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

		
	<script>
        const itemType = document.getElementById('itemType');
        const itemCreate1 = document.getElementById('itemCreate1');
        const itemCreate2 = document.getElementById('itemCreate2');
        const itemCreate3 = document.getElementById('itemCreate3');
        const itemCreate4 = document.getElementById('itemCreate4');
        const viewers = {
            Assignment: document.getElementById('assignmentViewer'),
            Quiz: document.getElementById('quizViewer'),
            File: document.getElementById('fileViewer'),
            Discussion: document.getElementById('discussionViewer')
        };

        itemType.addEventListener('change', function () {
            const selected = this.value;

			
            // Hide all viewers and remove 'required' from their inputs
			Object.values(viewers).forEach(viewer => {
				viewer.style.display = 'none';

				// Remove required from inputs inside hidden viewers
				const input = viewer.querySelector('select');
				if (input) {
					input.removeAttribute('required');
				}
			});
            // Show the selected one and add 'required' to its input
			if (viewers[selected]) {
				viewers[selected].style.display = 'block';

				const input = viewers[selected].querySelector('select');
				if (input) {
					input.setAttribute('required', 'required');
				}
			} else {
				viewers[selected].style.display = 'none';
			}
        });
		
        itemCreate1.addEventListener('change', function () {
            const selected = this.value;

            if (selected == "create") {
                document.getElementById('itemShow1').style.display = 'block';
  				document.getElementById("name1").setAttribute("required", "required");
            }
			else{
                document.getElementById('itemShow1').style.display = 'none';
  				document.getElementById("name1").removeAttribute("required");
			}
        });
		
        itemCreate2.addEventListener('change', function () {
            const selected = this.value;

            if (selected == "create") {
                document.getElementById('itemShow2').style.display = 'block';
  				document.getElementById("name2").setAttribute("required", "required");
            }
			else{
                document.getElementById('itemShow2').style.display = 'none';
  				document.getElementById("name2").removeAttribute("required");
			}
        });
		
        itemCreate3.addEventListener('change', function () {
            const selected = this.value;

            if (selected == "create") {
                document.getElementById('itemShow3').style.display = 'block';
  				document.getElementById("name3").setAttribute("required", "required");
            }
			else{
                document.getElementById('itemShow3').style.display = 'none';
  				document.getElementById("name3").removeAttribute("required");
			}
        });
		
        itemCreate4.addEventListener('change', function () {
            const selected = this.value;

            if (selected == "create") {
                document.getElementById('itemShow4').style.display = 'block';
  				document.getElementById("name4").setAttribute("required", "required");
            }
			else{
                document.getElementById('itemShow4').style.display = 'none';
  				document.getElementById("name4").removeAttribute("required");
			}
        });
    </script>
@endsection


		<!-- Vertically Centered Modals -->
		<div class="modal fade" id="exampleModalCenter2" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Module </h5>
                        <i class="fas fa-plus" style="margin-left: 5px;"></i>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('insert.module', ['uid' => $account->id, 'sid' => $subject->id]) }}" method="POST"  >
                        @csrf
                        <div class="modal-body">
                            
                            <!-- Title -->
                            <div class="form-group row align-items-center">
                                <label for="title" class="col-md-3 col-form-label" style="white-space: nowrap;">Module Name</label>
                                <div class="col-md-9">
                                    <input id="name" name="name" class="form-control" type="text" placeholder="Module Name">
                                </div>
                            </div>
                            <!-- End Title -->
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
		<div class="modal fade" id="exampleModalCenter3" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Update Module</h5>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('update.module', ['uid' => $account->id]) }}" method="get"  >
                        @csrf
                        <div class="modal-body">
                            
                            <!-- Title -->
                            <div class="form-group row align-items-center">                                    
                                <input type="text" class="form-control" id="edit-id" name="editid" value="" placeholder="ID" hidden/>                            
                                <label for="title" class="col-md-3 col-form-label" style="white-space: nowrap;">Module Name</label>
                                <div class="col-md-9">
                                    <input id="edit-name" name="editname" class="form-control" type="text" placeholder="Module Name">
                                </div>
                            </div>
                            <!-- End Title -->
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
		<div class="modal fade" id="exampleModalCenter4" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Delete Module</h5>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('delete.module', ['uid' => $account->id]) }}" method="get"  >
                        @csrf
                        <div class="modal-body">
                            
                            <!-- Title -->
                            <div class="form-group row align-items-center">      
                                
                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">  
                                    <span>
                                    <h4>Are you going to delete this module?</h4>  
                                    <h5> Module elements will not deleted.</h6>                          
                                    </span>
                                </div>
                                <div class="d-flex" style="padding-left: 15px; padding-top: 10px;">
                                    <input type="text" class="form-control" id="edit-ids" name="editids" value="" placeholder="ID" hidden/>                            
                                    
                                    <label for="title" class="col-md-3 col-form-label" style="white-space: nowrap;">Module Name</label>
                                    <div class="col-md-9">
                                        <input id="edit-names" disabled name="editnames" class="form-control" type="text" placeholder="Module Name">
                                    </div>
                                </div>
                            </div>
                            <!-- End Title -->
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                            <button type="submit" class="btn btn-primary">Yes</button>
                        </div>
                    
                    </form>
				</div>
			</div>
		</div>
		<!-- End Vertically Centered Modals -->

        <!-- Add Item Modal -->
		<div class="modal fade" id="addItemModal" tabindex="-1" aria-labelledby="addItemModalLabel" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered">
				<div class="modal-content">
				
				<div class="modal-header">
					<h5 class="modal-title" id="addItemModalLabel">Add Item</h5>
					<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
				</div>
				<form class="needs-validation" action="{{ route('insert.moduleitem', ['uid' => $account->id, 'sid' => $subject->id]) }}" method="POST" enctype="multipart/form-data">
				@csrf
					<div class="modal-body">					
						<div class="mb-3">						
							<input type="text" name="moduleid" class="form-control" id="moduleid" placeholder="Enter item title" hidden>
						</div>
						<div class="mb-3">
							<div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">
							<label for="itemType" class="form-label" style="white-space: nowrap;">
								Item Type
							</label>
							<select class="form-control" name="type" id="itemType" required>
								<option value="Assignment" selected>Assignment</option>
								<option value="Quiz">Quiz</option>
								<option value="File">File</option>
								<option value="Discussion">Discussion</option>
							</select>
							</div>
						</div>
						<div class="mb-3">
							<!-- Content viewers -->
							<div id="assignmentViewer" class="content-viewer" style="display: block; visibility: visible;">
								<div class="picker" role="group" aria-label="Associate files with module">
									<div class="picker__title">
										<i class="fas fa-file-signature"></i>
										<span>Select the assignment you want to associate with this module, or add an assignment by selecting "Create Assignment".</span>
									</div>

									<div class="picker__box">
										<select multiple size="8" name="itemassignment" id="itemCreate1" aria-label="Files" required>
										<optgroup label="">
											<option value="create">[Create Assignment]</option>
										</optgroup>
										<optgroup label="file list">
											@foreach($assignments as $ass)
											<option value="{{$ass->id}}">{{$ass->name}}</option>
											@endforeach
										</optgroup>
										</select>

									</div>
											
									<div class="mb-3" id="itemShow1" style="display: none;">	
										<div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">
										<label for="itemType" class="form-label" style="white-space: nowrap;">
											Assignment Name:</label>
										<input type="text" class="form-control" name="assignmentname" id="name1" placeholder="Enter assignment name">
										</div>
									</div>
								</div>
							</div>

							<div id="quizViewer" class="content-viewer">
								
								<div class="picker" role="group" aria-label="Associate files with module">
									<div class="picker__title">
										<i class="fas fa-rocket"></i>
										<span>Select the quiz you want to associate with this module, or add a new one by selecting "Create Quiz".</span>
									</div>

									<div class="picker__box">
										<select multiple size="8" name="itemquiz" id="itemCreate2" aria-label="Files">
										<optgroup label="">
											<option value="create">[Create Quiz]</option>
										</optgroup>
										<optgroup label="file list">
											@foreach($quizzes as $qui)
											<option value="{{$qui->id}}">{{$qui->name}}</option>
											@endforeach
										</optgroup>
										</select>

									</div>
											
									<div class="mb-3" id="itemShow2" style="display: none;">	
										<div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">
										<label for="itemType" class="form-label" style="white-space: nowrap;">
											Quiz Name:</label>
										<input type="text" class="form-control" name="quizname" id="name2" placeholder="Enter quiz name">
										</div>
									</div>
								</div>
							</div>

							<div id="fileViewer" class="content-viewer">
								
								<div class="picker" role="group" aria-label="Associate files with module">
									<div class="picker__title">
										<i class="fas fa-paperclip"></i>
										<span>Select the files you want to associate with this module, or add files by selecting "Create File".</span>
									</div>

									<div class="picker__box">
										<select multiple size="8" name="itemfile" id="itemCreate3" aria-label="Files">
										<optgroup label="">
											<option value="create">[Create File]</option>
										</optgroup>
										<optgroup label="file list">
											@foreach($files as $fil)
											<option value="{{$fil->id}}">{{$fil->name}}</option>
											@endforeach
										</optgroup>
										</select>

									</div>
											
									<div class="mb-3" id="itemShow3" style="display: none;">	
										<div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">
										<label for="itemType" class="form-label" style="white-space: nowrap;">
											Files:</label>
										<input type="file" id="name3" name="file-inputs">		
										</div>
									</div>
								</div>
							</div>

							<div id="discussionViewer" class="content-viewer">
								
								<div class="picker" role="group" aria-label="Associate files with module">
									<div class="picker__title">
										<i class="fas fa-comments"></i>
										<span>Select the topic you want to associate with this module, or add a topic by selecting "Create Topic".</span>
									</div>

									<div class="picker__box">
										<select multiple size="8" name="itemdiscussion" id="itemCreate4" aria-label="Files">
										<optgroup label="">
											<option value="create">[Create Topic]</option>
										</optgroup>
										<optgroup label="file list">
											@foreach($discussions as $dis)
											<option value="{{$dis->id}}">{{$dis->name}}</option>
											@endforeach
										</optgroup>
										</select>

									</div>
											
									<div class="mb-3" id="itemShow4" style="display: none;">	
										<div style="display: flex; align-items: center; gap: 10px; white-space: nowrap;">
										<label for="itemType" class="form-label" style="white-space: nowrap;">
											Topic Name:</label>
											<input type="text" class="form-control" name="discussionname" id="name4" placeholder="Enter topic name">

										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					
					<div class="modal-footer">
						<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary">Add Item</button>
					</div>
				</form>
				
				</div>
			</div>
		</div>
