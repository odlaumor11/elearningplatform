@extends('student.admin_master')

@section('student')
<style>
    body {
      font-family: Arial, sans-serif;
    }
    h1 {
      font-size: 24px;
      margin-bottom: 0;
    }
    .timestamp {
      color: #666;
      margin-bottom: 20px;
    }
    .question-box {
      border: 1px solid #ccc;
      padding: 20px;
      max-width: 800px;
      background-color: #f9f9f9;
    }
    .question-header {
      font-weight: bold;
      font-size: 18px;
      margin-bottom: 15px;
    }
    .points {
      float: right;
      font-size: 14px;
      color: #333;
    }
    .answers label {
      display: block;
      margin-bottom: 10px;
    }
    .right-panel {
      position: absolute;
      top: 40px;
      right: 40px;
      width: 200px;
    }
    .questions-list {
      margin-bottom: 20px;
    }
    .questions-list a {
      display: block;
      text-decoration: none;
      color: #333;
      margin-bottom: 5px;
    }
    .timer {
      font-size: 14px;
      color: #444;
    }
    .controls {
      margin-top: 20px;
    }
    .controls button {
      padding: 8px 16px;
      font-size: 14px;
      margin-right: 10px;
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
                                          <div class="timestamp">Started: Sep 15 at 6:22am</div>

                                          <div class="question-box">
                                            <div class="question-header">
                                              Question 1 <span class="points">1 pts</span>
                                            </div>
                                            <p>It defines a standard for binary portability across programs.</p>
                                            <form class="answers">
                                              <label><input type="radio" name="q1"> High-level Language (HLL)</label>
                                              <label><input type="radio" name="q1"> Application programming interface (API)</label>
                                              <label><input type="radio" name="q1"> Instruction set architecture (ISA)</label>
                                              <label><input type="radio" name="q1"> Application binary interface (ABI)</label>
                                            </form>
                                            <div class="controls">
                                              <button type="button">Next ▶</button>
                                            </div>
                                          </div>

                                          <div class="right-panel">
                                            <div class="questions-list">
                                              <strong>Questions</strong><br>
                                              <a href="#">❓ Question 1</a>
                                              <a href="#">❓ Question 2</a>
                                              <a href="#">❓ Question 3</a>
                                              <a href="#">❓ Question 4</a>
                                              <a href="#">❓ Question 5</a>
                                              <a href="#">❓ Question 6</a>
                                              <a href="#">❓ Question 7</a>
                                              <a href="#">❓ Question 8</a>
                                              <a href="#">❓ Question 9</a>
                                            </div>
                                            <div class="timer">
                                              <strong>Time Running:</strong><br>
                                              13 Minutes, 31 Seconds
                                            </div>
                                          </div>

                                          <div class="controls">
                                            <button type="submit">Submit Quiz</button>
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
      