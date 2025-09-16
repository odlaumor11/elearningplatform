@extends('student.admin_master')

@section('student')
<style>
    body {
      font-family: Arial, sans-serif;
    }
    h1 {
      font-size: 26px;
      margin-bottom: 10px;
    }
    .quiz-info {
      font-size: 16px;
      margin-bottom: 30px;
      border-bottom: 1px solid #ccc;
      padding-bottom: 10px;
    }
    .quiz-info span {
      margin-right: 20px;
    }
    .btn {
      background-color: #2c71c6;
      color: white;
      padding: 10px 20px;
      border: none;
      font-size: 16px;
      border-radius: 4px;
      cursor: pointer;
      margin-bottom: 30px;
    }
    .attempt-history h2 {
      font-size: 20px;
      margin-bottom: 10px;
    }
    table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 30px;
    }
    th, td {
      text-align: left;
      padding: 10px;
      border-bottom: 1px solid #ccc;
    }
    .latest {
      font-weight: bold;
    }
    .alert {
      background-color: #ffe5e5;
      color: #c00;
      padding: 10px;
      border: 1px solid #f5c2c2;
      border-radius: 4px;
      width: fit-content;
      margin-bottom: 20px;
    }
    .score {
      font-size: 16px;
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
                                    <h3 style="margin: 0;">{{ $subject->title }}</h3>
                                    <h4 style="color: #666; text-transform: uppercase; margin-top: 4px;">
                                        {{ $subject->description }}
                                    </h4>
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
                                          
                                            <h1>Quiz No. 1</h1>

                                          <div class="quiz-info">
                                            <span><strong>Due</strong> No due date</span>
                                            <span><strong>Points</strong> 15</span>
                                            <span><strong>Questions</strong> 15</span>
                                            <span><strong>Time Limit</strong> 15 Minutes</span>
                                            <br>
                                            <span><strong>Allowed Attempts</strong> Unlimited</span>
                                          </div>

                                          <button class="btn">Take the Quiz Again</button>

                                          <div class="attempt-history">
                                            <h2>Attempt History</h2>
                                            <table>
                                              <tr>
                                                <th>Attempt</th>
                                                <th>Time</th>
                                                <th>Score</th>
                                              </tr>
                                              <tr class="latest">
                                                <td>Attempt 1</td>
                                                <td>4 minutes</td>
                                                <td>0 out of 15</td>
                                              </tr>
                                            </table>

                                            <p>Quiz results are protected for this quiz and are not visible to students.</p>
                                            <div class="alert">⚠️ Correct answers are hidden.</div>
                                            <div class="score">Score for this attempt: 0 out of 15</div>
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
      
      
<script>
  function toggleDropdown() {
    document.getElementById("dropdownMenu").classList.toggle("active");
  }
</script>
@endsection
       