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
    .form-group {
      width: 100%;
      margin-bottom: 1rem;
    }

    label {
      display: block;
      margin-bottom: 0.5rem;
      font-weight: 500;
    }

    input[type="text"] {
      width: 100%;
      padding: 0.75rem;
      font-size: 1rem;
      border: 1px solid #ccc;
      border-radius: 4px;
      box-sizing: border-box;
    }
        .question-header {
            background-color: #f5f6f7;
            padding: 10px 15px;
            border-bottom: 1px solid #ccc;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .drag-handle {
            cursor: move;
            margin-right: 10px;
            color: #999;
        }
        .question-content {
            padding: 15px;
        }
        .icon-btn {
            background: none;
            border: none;
            cursor: pointer;
            color: #444;
            margin-left: 10px;
        }
        .icon-btn:hover {
            color: #000;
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
                                            
                                            <h1><u>Quiz List of Questions</u></h1>
                                                                                
                                            <div class="form-group" style="width: 100%;">
                                                <label for="assignment-name">Quiz Name</label>
                                                <input type="text" id="assignment-name" name="name" disabled value="{{$quizzes->name}}">
                                            </div>
                                        </div>
                                    </div>
                                                                        
                                    <div class="row">
                                        <div class="col-lg-12 mb-5">
                                            <!-- <button class="add-button">+ Module</button> -->
                                        <div class="d-flex justify-content-end">
                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <h3 class="mb-0 mr-5">Total Questions: {{ $questionscount }}</h3>
                                                <a class="btn btn-primary d-flex align-items-center" data-toggle="modal" href="#exampleModalCenterQuestion">
                                                    <i class="fas fa-plus mr-2"></i> Create Question
                                                </a>
                                            </div>

                                        </div>  
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-lg-12 mb-5">
                                            @foreach($questions as $q)
                                            <div class="container mt-4">
                                                <div class="border rounded">
                                                    <!-- Header -->
                                                    <div class="question-header">
                                                        <div class="d-flex align-items-center">
                                                            <strong>{{$q->code}}</strong>
                                                        </div>
                                                        <div>
                                                            <button class="icon-btn" data-toggle="modal" href="#exampleModalCenterEditQuestion" title="Edit">
                                                                <i class="fas fa-pen"></i>
                                                            </button>
                                                            <button class="icon-btn" title="Delete">
                                                                <i class="fas fa-times"></i>
                                                            </button>
                                                        </div>
                                                    </div>

                                                    <!-- Content -->
                                                    <div class="question-content">
                                                        {{$q->question}}
                                                    </div>
                                                </div>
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
@endsection
        <!-- Vertically Centered Modals -->
		<div class="modal fade" id="exampleModalCenterQuestion" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Question </h5>
                        <i class="fas fa-plus" style="margin-left: 5px;"></i>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('insert.question', ['uid' => $account->id, 'sid' => $subject->id, 'qid' => $quizzes->id]) }}" method="POST"  >
                        @csrf
                        <div class="modal-body">
                            
                            <!-- Title -->
                            <div class="form-group row align-items-center">
                                <div class="col-md-6">
                                    <input id="name" name="code" class="form-control" type="text" placeholder="Question Code" required>
                                </div>
                                <div class="col-md-6">
                                    <select class="custom-select" name="type" id="questionSelect" required>
                                        <option value="Multiple Choice" selected>Multiple Choice</option>
                                    </select>
                                </div>
                            </div>
                                                
                            <div class="form-group row align-items-center">
                                <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Question</label>
                                <div class="col-md-9" style="padding-left: 15px;">
                                    <textarea id="description" name="question" class="form-control" type="text" placeholder="Content Description" required></textarea>
                                </div>
                            </div>   
                                <p><em>Choices</em></p>
                            <div class="submission-info">
                                <table>
                                    <tr>
                                    <td style="width: 30%; text-align: right;">
                                        <input class="form-control" type="checkbox" id="seeresult" name="check1">Correct Answer</input>
                                    </td>
                                    <td style="width: 70%; text-align: left;">
                                        <input id="name" name="choice1" class="form-control" type="text" placeholder="Answer Text" required>
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="width: 30%; text-align: right;">
                                        <input class="form-control" type="checkbox" id="seeresult" name="check2">Correct Answer</input>
                                    </td>
                                    <td style="width: 70%; text-align: left;">
                                        <input id="name" name="choice2" class="form-control" type="text" placeholder="Answer Text" required>
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="width: 30%; text-align: right;">
                                        <input class="form-control" type="checkbox" id="seeresult" name="check3">Correct Answer</input>
                                    </td>
                                    <td style="width: 70%; text-align: left;">
                                        <input id="name" name="choice3" class="form-control" type="text" placeholder="Answer Text" required>
                                    </td>
                                    </tr>
                                    <tr>
                                    <td style="width: 30%; text-align: right;">
                                        <input class="form-control" type="checkbox" id="seeresult" name="check4">Correct Answer</input>
                                    </td>
                                    <td style="width: 70%; text-align: left;">
                                        <input id="name" name="choice4" class="form-control" type="text" placeholder="Answer Text" required>
                                    </td>
                                    </tr>
                                </table>
                            </div>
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
         <div class="modal fade" id="exampleModalCenterEditQuestion" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
			<div class="modal-dialog modal-dialog-centered" role="document">
				<div class="modal-content">
					<div class="modal-header" style="display: flex; justify-content: space-between; align-items: center;">
						<h5 class="modal-title" id="exampleModalCenterTitle">Question Update</h5>

						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
            
                    <!-- Create Account Form -->
                    <form class="needs-validation" action="{{ route('insert.question', ['uid' => $account->id, 'sid' => $subject->id, 'qid' => $quizzes->id]) }}" method="POST"  >
                        @csrf
                        <div class="modal-body">
                            
                            <!-- Title -->
                            <div class="form-group row align-items-center">
                                <div class="col-md-6">
                                    <input id="name" name="code" class="form-control" type="text" placeholder="Question Code" required>
                                </div>
                                <div class="col-md-6">
                                    <select class="custom-select" name="type" id="questionSelect" required>
                                        <option value="Multiple Choice" selected>Multiple Choice</option>
                                    </select>
                                </div>
                            </div>
                                                
                            <div class="form-group row align-items-center">
                                <label for="description" class="col-md-3 col-form-label" style="white-space: nowrap;">Question</label>
                                <div class="col-md-9" style="padding-left: 15px;">
                                    <textarea id="description" name="question" class="form-control" type="text" placeholder="Content Description" required></textarea>
                                </div>
                            </div>   
                                <p><em>Choices</em></p>
                            <div class="submission-info">
                                <table>
                                    <tr>
                                    <td style="width: 30%; text-align: right;">
                                        <input class="form-control" type="checkbox" id="seeresult" name="check1">Correct Answer</input>
                                    </td>
                                    <td style="width: 70%; text-align: left;">
                                        <input id="name" name="choice1" class="form-control" type="text" placeholder="Answer Text" required>
                                    </td>
                                    </tr>
                                </table>
                            </div>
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
     

