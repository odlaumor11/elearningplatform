@extends('teacher.admin_master')

@section('teacher')

				<!-- Content Body -->
				<div class="u-body">
					<!-- Doughnut Chart -->
					<div class="row">

					    <!-- Card -->
                        <div class="card col-lg-12 mb-5">
                            <!-- Card Header -->
                            <header class="card-header" style="display: flex; justify-content: space-between; align-items: center;">
                                <h2 class="h4 card-header-title">My Subjects</h2>
                                <a class="btn btn-primary" data-toggle="modal" href="#exampleModalCenter" style="display: flex; align-items: center;">
                                    <i class="fas fa-plus" style="margin-right: 5px;"></i> Create Subject
                                </a>
                            </header>
                            <!-- End Card Header -->

                            <!-- Crad Body -->
                            <div class="card-body pt-0">
                                <!-- Table -->
                                <div class="table-responsive">
                                    <div class="table-header">
                                        <h4 class="h4 card-header-title">Published</h4>
                                    </head>
                                    <table class="table table-hover mb-0">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>Title</th>
                                            <th>Desciption</th>
                                            <th>Grade</th>
                                            <th>Section</th>
                                            <th class="text-center">Actions</th>
                                        </tr>
                                        </thead>

                                        <tbody>
                                            
                                        @php($i = 1)
                                        @foreach($subjectspub as $sub) 
                                        <tr>
                                            <td class="font-weight-semi-bold">{{ $i++ }}</td>
                                            <td class="font-weight-semi-bold">{{$sub->title}}</td>
                                            <td class="font-weight-semi-bold">{{$sub->description}}</td>
                                            <td class="font-weight-semi-bold">{{$sub->grade}}</td>
                                            <td class="font-weight-semi-bold">{{$sub->section}}</td>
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
                                                                    <a class="d-block link-dark" href="{{route('teachersubject',['uid' => $account->id, 'sid' => $sub->id])}}">View</a>
                                                                </li>
                                                            </ul>
                                                        </div>
                                                    </div>
                                                    <!-- End Actions Menu -->
                                                </div>
                                                <!-- End Actions -->
                                            </td>
                                        </tr>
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
                    
				</div>
				<!-- End Content Body -->
       
		</main>
		<!-- End Main -->     
@endsection
