@extends('admin.admin_master')

@section('admin')

				<!-- Content Body -->
				<div class="u-body">
					<!-- Doughnut Chart -->

					<div class="row">

                        <div class="card col-lg-12 mb-5">
                            <!-- Card -->
                            <div class="card h-100">

                                <div class="d-flex" style="padding-left: 15px; padding-top: 15px;">
                                    @if($accounttype == "admin")
                                    <h3 class="card-title mb-0">Administrator Accounts List</h3>
                                    @elseif($accounttype == "teacher")
                                    <h3 class="card-title mb-0">Teacher Accounts List</h3>
                                    @elseif($accounttype == "student")
                                    <h3 class="card-title mb-0">Student Accounts List</h3>
                                    @endif
                                </div>
                                <!-- Card Header -->
                                <header class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                                    
                                        
                                    <!-- Card Tabs -->
                                    <ul id="panelTabs1" class="nav nav-tabs card-header-tabs" role="tablist">
                                        <li class="nav-item">                        
                                        <a id="panelTabInvoker1-3" class="nav-link active" href="#panelTab1-1" role="tab" aria-controls="panelTabs1" aria-selected="true"
                                            data-toggle="pill">Active</a>
                                        </li>
                                        <li class="nav-item">
                                        <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-2" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                            data-toggle="pill">Inactive</a>
                                        </li>
                                        <li class="nav-item">
                                        <a id="panelTabInvoker1-3" class="nav-link" href="#panelTab1-3" role="tab" aria-controls="panelTabs1" aria-selected="false"
                                            data-toggle="pill">Blocked</a>
                                        </li>                                
                                    </ul>
                                    <!-- End Card Tabs -->
                                </header>
                                <!-- End Card Header -->
                            
                                <!-- Crad Body -->
                                <div class="card-body pt-0">
                                    <div class="tab-content" style="padding-bottom: 20px;">                                                                
                                        <div id="panelTab1-1" class="tab-pane fade show active" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                            <!-- Card -->
                                            <div class="card mb-5">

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
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                                
                                                            @php($i = 1)
                                                            @foreach($accounts as $acc)                                         
                                                            @if($acc->status == "Active")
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
                                                                <td class="text-center">
                                                                    <!-- Actions -->
                                                                    <div class="dropdown">
                                                                        <!-- Actions Invoker -->
                                                                        <a id="basicTable1MenuInvoker" class="u-icon-sm link-muted" href="#" role="button" aria-haspopup="true" aria-expanded="false"
                                                                            data-toggle="dropdown"
                                                                            data-offset="8">
                                                                            <span class="ti-more"></span>
                                                                        </a>
                                                                        <!-- End Actions Invoker -->

                                                                        <!-- Actions Menu -->
                                                                        <div class="dropdown-menu dropdown-menu-right" style="width: 150px;">
                                                                            <div class="card border-0 p-3">
                                                                                <ul class="list-unstyled mb-0">
                                                                                    <li class="mb-3">
                                                                                        <a class="d-block link-dark" href="{{route('account.resetpassword',['id' => $acc->id])}}">Reset Password</a>
                                                                                    </li>
                                                                                    <li class="mb-3">
                                                                                        <a class="d-block link-dark" href="{{route('account.deactivate',['id' => $acc->id])}}">Deactivate</a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <!-- End Actions Menu -->
                                                                    </div>
                                                                    <!-- End Actions -->
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <!-- End Table -->
                                                </div>
                                            </div>
                                        </div>                                                                
                                        <div id="panelTab1-2" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                             <!-- Card -->
                                            <div class="card mb-5">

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
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                                
                                                            @php($i = 1)
                                                            @foreach($accounts as $acc)                                         
                                                            @if($acc->status == "Inactive")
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
                                                                <td class="text-center">
                                                                    <!-- Actions -->
                                                                    <div class="dropdown">
                                                                        <!-- Actions Invoker -->
                                                                        <a id="basicTable1MenuInvoker" class="u-icon-sm link-muted" href="#" role="button" aria-haspopup="true" aria-expanded="false"
                                                                            data-toggle="dropdown"
                                                                            data-offset="8">
                                                                            <span class="ti-more"></span>
                                                                        </a>
                                                                        <!-- End Actions Invoker -->

                                                                        <!-- Actions Menu -->
                                                                        <div class="dropdown-menu dropdown-menu-right" style="width: 150px;">
                                                                            <div class="card border-0 p-3">
                                                                                <ul class="list-unstyled mb-0">
                                                                                    <li class="mb-3">
                                                                                        <a class="d-block link-dark" href="{{route('account.active',['id' => $acc->id])}}">Active</a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <!-- End Actions Menu -->
                                                                    </div>
                                                                    <!-- End Actions -->
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <!-- End Table -->
                                                </div>
                                            </div>
                                        </div>                                                                
                                        <div id="panelTab1-3" class="tab-pane fade" role="tabpanel" aria-labelledby="panelTabInvoker1-3">
                                             <!-- Card -->
                                            <div class="card mb-5">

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
                                                                <th class="text-center">Actions</th>
                                                            </tr>
                                                            </thead>

                                                            <tbody>
                                                                
                                                            @php($i = 1)
                                                            @foreach($accounts as $acc)                                         
                                                            @if($acc->status == "Blocked")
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
                                                                <td class="text-center">
                                                                    <!-- Actions -->
                                                                    <div class="dropdown">
                                                                        <!-- Actions Invoker -->
                                                                        <a id="basicTable1MenuInvoker" class="u-icon-sm link-muted" href="#" role="button" aria-haspopup="true" aria-expanded="false"
                                                                            data-toggle="dropdown"
                                                                            data-offset="8">
                                                                            <span class="ti-more"></span>
                                                                        </a>
                                                                        <!-- End Actions Invoker -->

                                                                        <!-- Actions Menu -->
                                                                        <div class="dropdown-menu dropdown-menu-right" style="width: 150px;">
                                                                            <div class="card border-0 p-3">
                                                                                <ul class="list-unstyled mb-0">
                                                                                    <li class="mb-3">
                                                                                        <a class="d-block link-dark" href="{{route('account.unblock',['id' => $acc->id])}}">Unblocked</a>
                                                                                    </li>
                                                                                </ul>
                                                                            </div>
                                                                        </div>
                                                                        <!-- End Actions Menu -->
                                                                    </div>
                                                                    <!-- End Actions -->
                                                                </td>
                                                            </tr>
                                                            @endif
                                                            @endforeach

                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <!-- End Table -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                                <!-- Crad Body -->

                            </div>
                        </div>

					</div>
                    
				</div>
				<!-- End Content Body -->
@if(session('success'))
    <script>
        alert('{{ session('success') }}');
    </script>
@endif
      
		</main>
		<!-- End Main -->           
@endsection
