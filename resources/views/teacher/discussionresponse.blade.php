@extends('teacher.admin_master')

@section('teacher')
<style>
    body {
      font-family: Arial, sans-serif;
      background-color: #fefefe;
    }
    .post-container {
      border: 1px solid #ddd;
      padding: 15px;
      position: relative;
      border-radius: 8px;
    }
    .profile {
      display: flex;
      align-items: center;
      margin-bottom: 8px;
    }
    .profile img {
      border-radius: 50%;
      width: 40px;
      height: 40px;
      margin-right: 10px;
    }
    .name {
      font-weight: bold;
      color: #0d47a1;
    }
    .badge {
      background-color: #e3e3e3;
      border-radius: 12px;
      padding: 2px 8px;
      font-size: 12px;
      margin-left: 5px;
    }
    .time {
      color: #555;
      font-size: 12px;
      margin-top: -4px;
    }
    .message {
      margin-top: 10px;
      margin-bottom: 10px;
    }
    .mark-unread {
      color: #0d47a1;
      font-size: 14px;
      cursor: pointer;
    }
    .menu {
      position: absolute;
      right: 10px;
      top: 10px;
    }
    .dropdown {
      border: 1px solid #ccc;
      border-radius: 6px;
      width: 160px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      background-color: white;
      position: absolute;
      top: 30px;
      right: 0;
      display: none;
      z-index: 100;
    }
    .dropdown.active {
      display: block;
    }
    .dropdown div {
      padding: 8px 12px;
      cursor: pointer;
    }
    .dropdown div:hover {
      background-color: #f0f0f0;
    }
    .menu-button {
      cursor: pointer;
      font-weight: bold;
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
                                            
                                            <h1><u>Topic Responses</u></h1>
                                                <div style="border: 1px solid #ddd; border-radius: 8px; padding: 20px; font-family: 'Helvetica Neue', sans-serif;">
                                                <div style="display: flex; justify-content: space-between; align-items: center;">
                                                    <h2 style="margin: 0; font-size: 24px;">{{$discussions->name}}</h2>
                                                    <div style="display: flex; align-items: center; gap: 10px;">
                                                    <span style="color: #555;">{{$discussioncount}} Replies</span>
                                                    <svg style="width: 20px; height: 20px; fill: #1f9d55;" viewBox="0 0 20 20">
                                                        <path d="M7.629 13.708L3.31 9.39l1.414-1.414 2.905 2.905 6.555-6.555 1.414 1.414z" />
                                                    </svg>
                                                 
                                                    </div>
                                                </div>                                               
                                                

                                                <a class="btn btn-primary" data-toggle="modal" href="#exampleModalCenterResponse" style="margin-top: 20px; padding: 10px 20px; background-color: #2179b5; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer;">
                                                    Reply
                                                </a>
                                                </div>

                                        </div>
                                    </div>
                                                                        
                                    <div class="row">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($responses as $res)
                                            <div class="post-container">
                                            <div class="profile">
                                              
                                                @if($res->photo == "none")
                                                  <img src="{{asset('assets/img-temp/avatars/user-unknown.jpg')}}" alt="Profile Picture">
                                                @else
                                                  <img src="{{asset('accounts/'.$res->userid.'/user-account.png')}}" alt="Profile Picture">
                                                @endif
                                                <div>
                                                <div><span class="name">{{$res->name}}</span><span class="badge">{{$res->type}}</span></div>
                                                <div class="time">{{ \Carbon\Carbon::parse($res->created_at)->format('M j, Y g:i A') }}</div>
                                                </div>
                                            </div>

                                            <div class="message">{{$res->response}}</div>

<!-- 
                                            <div class="menu">
                                                <div class="menu-button" onclick="toggleDropdown()">⋮</div>
                                                <div class="dropdown" id="dropdownMenu">
                                                <div>✏️ Edit</div>
                                                <div>🗑️ Delete</div>
                                                </div>
                                            </div> -->
                                            </div>
                                            @endforeach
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
      
      
<script>
  function toggleDropdown() {
    document.getElementById("dropdownMenu").classList.toggle("active");
  }
</script>
@endsection
       <!-- Vertically Centered Modals -->
		<div class="modal fade" id="exampleModalCenterResponse" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Response </h5>
                        <i class="fas fa-plus" style="margin-left: 5px;"></i>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('submit.response', ['uid' => $account->id, 'sid' => $subject->id, 'did' => $discussions->id]) }}" method="POST"  >
                        @csrf
                        <div class="modal-body">
                                        
                            <div class="form-group row align-items-center">
                                <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Question</label>
                                <div class="col-md-9" style="padding-left: 15px;">
                                    <textarea id="description" name="response" class="form-control" type="text" placeholder="Topic Discussion" required></textarea>
                                </div>
                            </div>   
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Submit</button>
                        </div>
                    
                    </form>
				</div>
			</div>
		</div>